<?php

namespace App\Http\Controllers\Auth;

use Session;
use Redirect;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ResetsPasswords;

class PasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset requests
    | and uses a simple trait to include this behavior. You're free to
    | explore this trait and override any methods you wish to tweak.
    |
    */

    use ResetsPasswords;

    /**
     * Create a new password controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * The framework's broker works on the stock email and password columns.
     * This site resets passwords through forgotUser() and resetPassword(),
     * which use u_email, u_pass and reset_password_code, so send the stock
     * routes there instead.
     */
    public function showResetForm()
    {
        return $this->backToLogin();
    }

    public function sendResetLinkEmail()
    {
        return $this->backToLogin();
    }

    public function reset()
    {
        return $this->backToLogin();
    }

    protected function backToLogin()
    {
        Session::flash('notificationError', 'Please use the Forgot Password link to reset your password.');
        return Redirect::route('login');
    }
}
