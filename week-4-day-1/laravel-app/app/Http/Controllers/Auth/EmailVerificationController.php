<?php
namespace App\\Http\\Controllers\\Auth;
use App\\Http\\Controllers\\Controller;
use Illuminate\\Foundation\\Auth\\EmailVerificationRequest;
use Illuminate\\Http\\RedirectResponse;
class EmailVerificationController extends Controller
{
    public function verify(EmailVerificationRequest $request): RedirectResponse {
        $request->fulfill();
        return redirect()->route('dashboard')->with('status','email-verified');
    }
}
