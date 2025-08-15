<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\VerifiesEmails;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Middleware;

#[Middleware('auth')] // Применяется ко всем методам контроллера
class VerificationController extends Controller
{
    use VerifiesEmails;

    protected $redirectTo = '/home';

    #[Middleware('signed')]
    #[Middleware('throttle:6,1')]
    public function verify(EmailVerificationRequest $request)
    {
        $request->fulfill();
        return redirect($this->redirectTo);
    }

    #[Middleware('throttle:6,1')]
    public function resend(Request $request)
    {
        $request->user()->sendEmailVerificationNotification();
        return back()->with('status', 'verification-link-sent');
    }

    public function notice()
    {
        return view('auth.verify-email');
    }
}
