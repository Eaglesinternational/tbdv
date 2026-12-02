<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AiAssistantController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\NotificationsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VideoRoomController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\TutorRequestController as AdminTutorRequestController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\SessionController as AdminSessionController;
use App\Http\Controllers\Admin\SubjectController as AdminSubjectController;
use App\Http\Controllers\Admin\FamilyPackageController as AdminFamilyPackageController;
use App\Http\Controllers\Parent\TutorRequestController as ParentTutorRequestController;
use App\Http\Controllers\Parent\ChildrenController;
use App\Http\Controllers\Parent\PaymentController as ParentPaymentController;
use App\Http\Controllers\Parent\SessionsController as ParentSessionsController;
use App\Http\Controllers\Teacher\StudentsController;
use App\Http\Controllers\Teacher\SessionsController;
use App\Http\Controllers\Teacher\EarningsController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->middleware('throttle:10,1');
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Password Reset
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendLink'])->name('password.email')->middleware('throttle:5,1');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showForm'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])->name('password.update');
});

Route::middleware(['auth', 'active', 'student.restricted'])->group(function () {
    Route::get('/contract', [ContractController::class, 'show'])->name('contract.show');
    Route::post('/contract', [ContractController::class, 'accept'])->name('contract.accept');
    Route::get('/contract/download', [ContractController::class, 'download'])->name('contract.download');

    Route::middleware('contract')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/notifications', [NotificationsController::class, 'index'])->name('notifications');
        Route::post('/notifications/read-all', [NotificationsController::class, 'markAllRead'])->name('notifications.read-all');
        Route::match(['get', 'post'], '/ai-assistant', [AiAssistantController::class, 'index'])->name('ai.index');

        Route::get('/room/{roomId}', [VideoRoomController::class, 'room'])->name('sessions.room');
        Route::post('/room/{session}/leave', [VideoRoomController::class, 'leave'])->name('sessions.leave');

        Route::post('/room/{roomId}/signal/join',   [\App\Http\Controllers\RoomSignalController::class, 'join'])->name('room.signal.join');
        Route::get('/room/{roomId}/signal/members',  [\App\Http\Controllers\RoomSignalController::class, 'members'])->name('room.signal.members');
        Route::post('/room/{roomId}/signal/ping',    [\App\Http\Controllers\RoomSignalController::class, 'ping'])->name('room.signal.ping');
        Route::post('/room/{roomId}/signal/signal',  [\App\Http\Controllers\RoomSignalController::class, 'signal'])->name('room.signal.signal');
        Route::get('/room/{roomId}/signal/poll',     [\App\Http\Controllers\RoomSignalController::class, 'poll'])->name('room.signal.poll');
        Route::post('/room/{roomId}/signal/leave',   [\App\Http\Controllers\RoomSignalController::class, 'leave'])->name('room.signal.leave');

        Route::post('/sessions/{session}/reschedule',          [\App\Http\Controllers\RescheduleController::class, 'propose'])->name('sessions.reschedule.propose');
        Route::post('/reschedule/{reschedule}/approve',        [\App\Http\Controllers\RescheduleController::class, 'approve'])->name('sessions.reschedule.approve');
        Route::post('/reschedule/{reschedule}/reject',         [\App\Http\Controllers\RescheduleController::class, 'reject'])->name('sessions.reschedule.reject');

        Route::get('/parent/progress/pdf',  [\App\Http\Controllers\Parent\ProgressController::class, 'pdf'])->name('parent.progress.pdf');

        Route::get('/messages', [\App\Http\Controllers\MessagesController::class, 'index'])->name('messages');
        Route::get('/messages/{conversation}', [\App\Http\Controllers\MessagesController::class, 'show'])->name('messages.show');
        Route::post('/messages/{conversation}', [\App\Http\Controllers\MessagesController::class, 'send'])->name('messages.send');
        Route::get('/messages/unread-count', [\App\Http\Controllers\MessagesController::class, 'unreadCount'])->name('messages.unread-count');
        Route::get('/messages/{conversation}/sync', [\App\Http\Controllers\MessagesController::class, 'sync'])->name('messages.sync');

        Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/messages', [\App\Http\Controllers\MessagesController::class, 'index'])->name('messages');
            Route::get('/messages/{conversation}', [\App\Http\Controllers\MessagesController::class, 'show'])->name('messages.show');
            Route::post('/messages/{conversation}', [\App\Http\Controllers\MessagesController::class, 'send'])->name('messages.send');
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/{user}', [AdminUserController::class, 'show'])->name('users.show');
            Route::get('/users/{user}/identity-document', [AdminUserController::class, 'downloadIdentityDocument'])->name('users.identity-document.download');
            Route::post('/users/{user}/approve', [AdminUserController::class, 'approve'])->name('users.approve');
            Route::post('/users/{user}/suspend', [AdminUserController::class, 'suspend'])->name('users.suspend');
            Route::post('/users/{user}/reactivate', [AdminUserController::class, 'reactivate'])->name('users.reactivate');
            Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
            Route::get('/tutor-requests', [AdminTutorRequestController::class, 'index'])->name('tutor-requests.index');
            Route::get('/tutor-requests/{tutorRequest}', [AdminTutorRequestController::class, 'show'])->name('tutor-requests.show');
            Route::post('/tutor-requests/{tutorRequest}/match', [AdminTutorRequestController::class, 'match'])->name('tutor-requests.match');
            Route::post('/tutor-requests/{tutorRequest}/price-decision', [AdminTutorRequestController::class, 'decidePrice'])->name('tutor-requests.price-decision');
            Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments/{payment}/payout', [AdminPaymentController::class, 'payout'])->name('payments.payout');
            Route::post('/payouts/{payout}/complete', [AdminPaymentController::class, 'markPayoutComplete'])->name('payouts.complete');
            Route::get('/sessions', [AdminSessionController::class, 'index'])->name('sessions.index');
            Route::get('/sessions/{session}', [AdminSessionController::class, 'show'])->name('sessions.show');
            Route::post('/sessions/{session}/approve', [AdminSessionController::class, 'approve'])->name('sessions.approve');
            Route::post('/sessions/{session}/reject', [AdminSessionController::class, 'reject'])->name('sessions.reject');
            Route::post('/sessions/{session}/cancel', [AdminSessionController::class, 'cancel'])->name('sessions.cancel');
            Route::get('/sessions/{session}/report', [AdminSessionController::class, 'report'])->name('sessions.report');
            Route::get('/sessions/{session}/live-status', [\App\Http\Controllers\Parent\SessionsController::class, 'liveStatus'])->name('sessions.live-status');

            Route::resource('/subjects', AdminSubjectController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('/family-packages', AdminFamilyPackageController::class)->only(['index', 'store', 'update', 'destroy']);
        });

        Route::middleware('role:parent')->prefix('parent')->name('parent.')->group(function () {
            Route::get('/tutor-requests', [ParentTutorRequestController::class, 'index'])->name('tutor-requests.index');
            Route::post('/tutor-requests', [ParentTutorRequestController::class, 'store'])->name('tutor-requests.store');
            Route::delete('/tutor-requests/{tutorRequest}', [ParentTutorRequestController::class, 'destroy'])->name('tutor-requests.destroy');
            Route::post('/tutor-requests/{tutorRequest}/counter-offer', [ParentTutorRequestController::class, 'counterOffer'])->name('tutor-requests.counter-offer');
            Route::post('/children/{student}/account', [ChildrenController::class, 'createAccount'])->name('children.account.create');
            Route::post('/children/{student}/account/password', [ChildrenController::class, 'resetAccount'])->name('children.account.password');

            Route::get('/children', [ChildrenController::class, 'index'])->name('children.index');
            Route::post('/children', [ChildrenController::class, 'store'])->name('children.store');

            Route::get('/payments', [ParentPaymentController::class, 'index'])->name('payments.index');
            Route::post('/payments/initiate', [ParentPaymentController::class, 'initiate'])->name('payments.initiate');
            Route::get('/payments/{payment}/callback', [ParentPaymentController::class, 'callback'])->name('payments.callback');
            Route::get('/invoices/{invoice}/download', [\App\Http\Controllers\InvoiceController::class, 'download'])->name('invoices.download');

            Route::get('/assignments', [\App\Http\Controllers\Parent\AssignmentController::class, 'index'])->name('assignments.index');
            Route::post('/assignments/{assignment}/disengage', [\App\Http\Controllers\Parent\AssignmentController::class, 'disengage'])->name('assignments.disengage');
            Route::delete('/assignments/{assignment}', [\App\Http\Controllers\Parent\AssignmentController::class, 'destroy'])->name('assignments.destroy');
            Route::get('/progress', [\App\Http\Controllers\Parent\ProgressController::class, 'index'])->name('progress.index');

            Route::get('/sessions', [ParentSessionsController::class, 'index'])->name('sessions.index');
            Route::get('/sessions/{session}', [ParentSessionsController::class, 'show'])->name('sessions.show');
            Route::get('/sessions/{session}/live-status', [ParentSessionsController::class, 'liveStatus'])->name('sessions.live-status');
            Route::post('/sessions/{session}/rate', [ParentSessionsController::class, 'rate'])->name('sessions.rate');
        });

        Route::middleware('role:teacher')->prefix('teacher')->name('teacher.')->group(function () {
            Route::get('/students', [StudentsController::class, 'index'])->name('students.index');

            Route::get('/sessions', [SessionsController::class, 'index'])->name('sessions.index');
            Route::post('/sessions', [SessionsController::class, 'store'])->name('sessions.store');
            Route::get('/sessions/{session}', [SessionsController::class, 'show'])->name('sessions.show');
            Route::post('/sessions/{session}/start', [SessionsController::class, 'start'])->name('sessions.start');
            Route::post('/sessions/{session}/complete', [SessionsController::class, 'complete'])->name('sessions.complete');
            Route::post('/sessions/{session}/cancel', [SessionsController::class, 'cancel'])->name('sessions.cancel');
            Route::post('/sessions/{session}/materials', [SessionsController::class, 'uploadMaterial'])->name('sessions.materials.upload');
            Route::post('/sessions/{session}/quizzes', [\App\Http\Controllers\Teacher\LearningController::class, 'createQuiz'])->name('sessions.quizzes.create');
            Route::post('/submissions/{submission}/review', [\App\Http\Controllers\Teacher\LearningController::class, 'reviewSubmission'])->name('submissions.review');

            Route::get('/earnings', [EarningsController::class, 'index'])->name('earnings.index');
        });

        Route::middleware('role:student')->prefix('student')->name('student.')->group(function () {
            Route::get('/learning', [\App\Http\Controllers\Student\LearningController::class, 'index'])->name('learning.index');
            Route::post('/assignments/{material}/submit', [\App\Http\Controllers\Student\LearningController::class, 'submitAssignment'])->name('assignments.submit');
            Route::post('/quizzes/{quiz}/submit', [\App\Http\Controllers\Student\LearningController::class, 'submitQuiz'])->name('quizzes.submit');
        });
    });
});
