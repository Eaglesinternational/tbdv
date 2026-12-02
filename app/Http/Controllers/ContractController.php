<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContractController extends Controller
{
    public function show(Request $request)
    {
        return view('contract.show', [
            'user'     => $request->user(),
            'readOnly' => $request->user()->hasAcceptedContract(),
        ]);
    }

    public function accept(Request $request)
    {
        $request->validate([
            'signed_name' => 'required|string|max:255',
            'accepted'    => 'accepted',
        ]);

        $version = $request->user()->isTeacher() ? 'TDB-ITCA-2026-v1' : 'TDB-PTSA-2026-v1';

        $request->user()->update([
            'contract_accepted_at' => now(),
            'contract_signed_name' => $request->signed_name,
            'contract_version'     => $version,
        ]);

        return redirect()->route('dashboard')->with('success', 'Contract accepted successfully.');
    }

    public function download(Request $request)
    {
        $user = $request->user();
        abort_unless($user->hasAcceptedContract(), 403, 'You have not signed the contract yet.');

        $label    = $user->isTeacher() ? 'Tutor_Contractor_Agreement' : 'Parent_Tutoring_Agreement';
        $pdf      = \Barryvdh\DomPDF\Facade\Pdf::loadView('contract.pdf', compact('user'));

        return $pdf->download('TDB_' . $label . '_' . str_replace(' ', '_', $user->name) . '.pdf');
    }
}
