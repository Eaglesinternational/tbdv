<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Jobs\SendPaymentNotification;
use App\Mail\PaymentSuccess;
use App\Models\Assignment;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = auth()->user()->payments()
            ->with(['assignment.request', 'assignment.teacher.teacherProfile', 'invoice', 'payout'])
            ->latest()->get();

        $assignments = Assignment::whereHas('request', fn ($q) => $q->where('parent_id', auth()->id()))
            ->where('status', 'active')->with(['request', 'familyPackage'])->get();

        $stats = [
            'total_paid' => $payments->where('status', 'success')->sum('amount'),
            'pending' => $payments->where('status', 'pending')->count(),
        ];

        return view('parent.payments.index', compact('payments', 'assignments', 'stats'));
    }

    public function initiate(Request $request)
    {
        $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'gateway'       => 'required|in:flutterwave,paystack',
        ]);

        $assignment = Assignment::findOrFail($request->assignment_id);

        $payment = Payment::create([
            'parent_id'     => auth()->id(),
            'assignment_id' => $assignment->id,
            'amount'        => $assignment->flat_rate,
            'currency'      => 'USD',
            'gateway'       => $request->gateway,
            'status'        => 'pending',
        ]);

        Invoice::create([
            'payment_id'     => $payment->id,
            'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($payment->id, 5, '0', STR_PAD_LEFT),
            'issued_at'      => now(),
        ]);

        $callbackUrl = route('parent.payments.callback', $payment);

        if ($payment->gateway === 'flutterwave') {
            if (!config('services.flutterwave.secret')) {
                $payment->delete();
                return back()->with('error', 'Flutterwave is not configured yet. Please contact support.');
            }

            $txRef = 'FLW-' . $payment->id . '-' . Str::upper(Str::random(8));
            $payment->update(['gateway_ref' => $txRef]);

            $response = Http::withToken(config('services.flutterwave.secret'))
                ->post('https://api.flutterwave.com/v3/payments', [
                    'tx_ref'       => $txRef,
                    'amount'       => (float) $payment->amount,
                    'currency'     => $payment->currency,
                    'redirect_url' => $callbackUrl,
                    'customer'     => [
                        'email' => auth()->user()->email,
                        'name'  => auth()->user()->name,
                    ],
                    'customizations' => [
                        'title'       => 'TDBV Tuition Payment',
                        'description' => ($assignment->request->subject ?? 'Tuition') . ' — $' . number_format($payment->amount, 2),
                    ],
                    'meta' => [
                        'payment_id'    => $payment->id,
                        'assignment_id' => $assignment->id,
                        'parent_id'     => auth()->id(),
                    ],
                ]);

            if ($response->successful() && data_get($response->json(), 'status') === 'success') {
                return redirect()->away(data_get($response->json(), 'data.link'));
            }

            Log::warning('Flutterwave initialization failed', ['payment_id' => $payment->id, 'response' => $response->body()]);
            return back()->with('error', 'Flutterwave error: ' . data_get($response->json(), 'message', 'Unknown error'));
        }

        // Paystack
        if (!config('services.paystack.secret')) {
            $payment->delete();
            return back()->with('error', 'Paystack is not configured yet. Please contact support.');
        }

        $reference = 'PAYSTACK-' . $payment->id . '-' . Str::upper(Str::random(8));
        $response = Http::withToken(config('services.paystack.secret'))
            ->post('https://api.paystack.co/transaction/initialize', [
                'email'        => auth()->user()->email,
                'amount'       => (int) round($payment->amount * 100),
                'currency'     => $payment->currency,
                'reference'    => $reference,
                'callback_url' => $callbackUrl,
                'metadata'     => [
                    'payment_id'    => $payment->id,
                    'assignment_id' => $assignment->id,
                    'parent_id'     => auth()->id(),
                ],
            ]);

        if ($response->successful() && data_get($response->json(), 'status') && data_get($response->json(), 'data.authorization_url')) {
            $payment->update(['gateway_ref' => data_get($response->json(), 'data.reference')]);
            return redirect()->away(data_get($response->json(), 'data.authorization_url'));
        }

        Log::warning('Paystack initialization failed', ['payment_id' => $payment->id, 'response' => $response->body()]);
        return back()->with('error', 'Paystack error: ' . data_get($response->json(), 'message', 'Unknown error'));
    }

    public function callback(Request $request, Payment $payment)
    {
        abort_if($payment->parent_id !== auth()->id(), 403);

        if ($payment->gateway === 'paystack') {
            $reference = $request->string('reference', $payment->gateway_ref)->toString();

            if (! $reference) {
                return redirect()->route('parent.payments.index')->with('error', 'Payment reference is missing.');
            }

            $response = Http::withToken(config('services.paystack.secret'))
                ->get('https://api.paystack.co/transaction/verify/' . $reference);

            if ($response->successful() && data_get($response->json(), 'data.status') === 'success') {
                $payment->update([
                    'status' => 'success',
                    'paid_at' => now(),
                    'gateway_ref' => $reference,
                ]);

                SendPaymentNotification::dispatch($payment);

                return redirect()->route('parent.payments.index')->with('success', 'Payment completed successfully.');
            }

            return redirect()->route('parent.payments.index')->with('error', 'Paystack could not verify the payment yet.');
        }

        if ($payment->gateway === 'flutterwave') {
            $txRef    = $request->query('tx_ref', $payment->gateway_ref);
            $status   = $request->query('status');
            $flwTxId  = $request->query('transaction_id');

            if ($status !== 'successful' || !$flwTxId) {
                return redirect()->route('parent.payments.index')->with('error', 'Flutterwave payment was not completed.');
            }

            $response = Http::withToken(config('services.flutterwave.secret'))
                ->get('https://api.flutterwave.com/v3/transactions/' . $flwTxId . '/verify');

            $data = data_get($response->json(), 'data');

            if ($response->successful() && data_get($response->json(), 'status') === 'success'
                && data_get($data, 'status') === 'successful'
                && (float) data_get($data, 'amount') >= (float) $payment->amount
                && data_get($data, 'tx_ref') === $payment->gateway_ref
            ) {
                $payment->update(['status' => 'success', 'paid_at' => now(), 'gateway_ref' => $txRef]);
                SendPaymentNotification::dispatch($payment);
                return redirect()->route('parent.payments.index')->with('success', 'Payment completed successfully.');
            }

            Log::warning('Flutterwave verification failed', ['payment_id' => $payment->id, 'response' => $response->body()]);
            return redirect()->route('parent.payments.index')->with('error', 'Flutterwave could not verify the payment.');
        }

        return redirect()->route('parent.payments.index')->with('error', 'Unknown payment gateway.');
    }
}
