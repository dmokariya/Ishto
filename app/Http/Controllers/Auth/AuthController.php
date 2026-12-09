<?php

namespace App\Http\Controllers\Auth;

use App\User;
use Validator;
use URL;
use Session;
use Hash;
use Auth;
use Redirect;
use Request;
use Mail;
use Twilio;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\ThrottlesLogins;
use Illuminate\Foundation\Auth\AuthenticatesAndRegistersUsers;

class AuthController extends Controller {
    /*
      |--------------------------------------------------------------------------
      | Registration & Login Controller
      |--------------------------------------------------------------------------
      |
      | This controller handles the registration of new users, as well as the
      | authentication of existing users. By default, this controller uses
      | a simple trait to add these behaviors. Why don't you explore it?
      |
     */

use AuthenticatesAndRegistersUsers,
    ThrottlesLogins;

    /**
     * Where to redirect users after login / registration.
     *
     * @var string
     */
    protected $redirectTo = '/login';

    /**
     * Create a new authentication controller instance.
     *
     * @return void
     */
    public function __construct() {
        $this->middleware($this->guestMiddleware(), ['except' => 'logout']);
    }

    /**
     * Route::auth() registers the framework's stock login and registration
     * pages, which expect the default users table. Point them at the pages
     * and handlers this site actually uses.
     */
    public function showLoginForm() {
        return view('login');
    }

    public function showRegistrationForm() {
        return view('signup');
    }

    public function login() {
        return $this->loginUser();
    }

    public function register() {
        return $this->registerUser();
    }

    protected function getLoginFacebook($auth = NULL) {
        if ($auth == 'auth') {
            try {
                \Hybrid_Endpoint::process();
            } catch (\Exception $e) {
                return Redirect::to("fbAuth");
            }
            return;
        }

        $config_array = array(
            'base_url' => URL::route('fbAuth', array('auth' => 'auth')),
            "providers" => array(
                "Facebook" => array(
                    "enabled" => true,
                    "keys" => array("id" => env('FB_ID'), "secret" => env('FB_SECRET')),
                    "scope" => "public_profile,email", // optional                    
                ),
            )
        );

        $oauth = new \Hybrid_Auth($config_array);
        $provider = $oauth->authenticate("Facebook");
        $profile = $provider->getUserProfile();
        $profile->type = 'facebook';
        $userFbId = User::where('fb_id', '=', $profile->identifier)->first();
        $userEmailId = $profile->email ? User::where('u_email', '=', $profile->email)->first() : NULL;
        if (!empty($userFbId)) {
            if ($this->signIn($userFbId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else if (!empty($userEmailId)) {
            // Only attach the provider to the existing account when Facebook
            // vouches for the address; otherwise anyone who can set their
            // profile e-mail could take the account over.
            if (strcasecmp($profile->emailVerified, $profile->email) !== 0) {
                Session::flash('notificationError', 'An account with this email address already exists. Please log in with your password.');
                return Redirect::to("/");
            }
            $userEmailId->fb_id = $profile->identifier;
            $userEmailId->save();
            if ($this->signIn($userEmailId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else {
            $data = array(
                'u_uniqid' => $this->getUserUniqueId(),
                'fb_id' => $profile->identifier,
                'u_name' => $this->random_username($profile->firstName . ' ' . $profile->lastName),
                'u_firstnm' => $profile->firstName,
                'u_lastnm' => $profile->lastName,
                'u_email' => $profile->email ? $profile->email : NULL,
                'u_status' => '1',
            );

            $user = User::create($data);
            $this->signIn($user);

            // send welcome email
            if ($profile->email) {
                welcomeEmail($profile->firstName . ' ' . $profile->lastName, $profile->email);
            }

            Session::flash('notificationSuccess', 'You Are Successfully Registered');
        }
        return Redirect::to("/");
    }

    protected function getLoginTwitter($auth = NULL) {
        if ($auth == 'auth') {
            try {
                \Hybrid_Endpoint::process();
            } catch (\Exception $e) {
                return Redirect::to("tAuth");
            }
            return;
        }

        $config_array = array(
            'base_url' => URL::route('tAuth', array('auth' => 'auth')),
            "providers" => array(
                "Twitter" => array(
                    "enabled" => true,
                    "keys" => array("key" => env('T_ID'), "secret" => env('T_SECRET')),
                    "scope" => "public_profile,email", // optional                    
                ),
            )
        );

        $oauth = new \Hybrid_Auth($config_array);
        $provider = $oauth->authenticate("Twitter");
        $profile = $provider->getUserProfile();
        $profile->type = 'twitter';
        $userTId = User::where('t_id', '=', $profile->identifier)->first();
        if (!empty($userTId)) {
            if ($this->signIn($userTId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else {
            $name = explode(' ', $profile->firstName);
            $first_name = isset($name[0]) && $name[0] ? $name[0] : '';
            $last_name = isset($name[1]) && $name[1] ? $name[1] : '';
            $data = array(
                'u_uniqid' => $this->getUserUniqueId(),
                't_id' => $profile->identifier,
                'u_name' => $this->random_username($profile->firstName),
                'u_firstnm' => $first_name,
                'u_lastnm' => $last_name,
                'u_email' => $profile->email ? $profile->email : NULL,
                'u_status' => '1',
            );

            $user = User::create($data);
            $this->signIn($user);

            Session::flash('notificationSuccess', 'You Are Successfully Registered');
        }
        return Redirect::to("/");
    }

    protected function getLoginLinkedIn($auth = NULL) {
        if ($auth == 'auth') {
            try {
                \Hybrid_Endpoint::process();
            } catch (\Exception $e) {
                return Redirect::to("lAuth");
            }
            return;
        }

        $config_array = array(
            'base_url' => URL::route('lAuth', array('auth' => 'auth')),
            "providers" => array(
                "LinkedIn" => array(
                    "enabled" => true,
                    "keys" => array("key" => env('L_ID'), "secret" => env('L_SECRET')),
                    "scope" => "public_profile,email", // optional
                ),
            )
        );

        $oauth = new \Hybrid_Auth($config_array);
        $provider = $oauth->authenticate("LinkedIn");
        $profile = $provider->getUserProfile();
        $profile->type = 'linkedin';
        $userLId = User::where('l_id', '=', $profile->identifier)->first();
        if (!empty($userLId)) {
            if ($this->signIn($userLId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else {
            $data = array(
                'u_uniqid' => $this->getUserUniqueId(),
                'l_id' => $profile->identifier,
                'u_name' => $this->random_username($profile->firstName . ' ' . $profile->lastName),
                'u_firstnm' => $profile->firstName,
                'u_lastnm' => $profile->lastName,
                'u_email' => $profile->email ? $profile->email : NULL,
                'u_status' => '1',
            );

            $user = User::create($data);
            $this->signIn($user);

            Session::flash('notificationSuccess', 'You Are Successfully Registered');
        }
        return Redirect::to("/");
    }

    protected function getLoginGoogle($auth = NULL) {
        if ($auth == 'auth') {
            try {
                \Hybrid_Endpoint::process();
            } catch (\Exception $e) {
                return Redirect::to("gAuth");
            }
            return;
        }

        $config_array = array(
            'base_url' => URL::route('gAuth', array('auth' => 'auth')),
            "providers" => array(
                "google" => array(
                    "enabled" => true,
                    "keys" => array("id" => env('G_ID'), "secret" => env('G_SECRET')),
                    "scope" => "https://www.googleapis.com/auth/userinfo.profile " . // optional
                    "https://www.googleapis.com/auth/userinfo.email", // optional
                ),
            )
        );

        $oauth = new \Hybrid_Auth($config_array);
        $provider = $oauth->authenticate("google");
        $profile = $provider->getUserProfile();
        $profile->type = 'google';
        $userGId = User::where('g_id', '=', $profile->identifier)->first();
        $userEmailId = $profile->email ? User::where('u_email', '=', $profile->email)->first() : NULL;
        if (!empty($userGId)) {
            if ($this->signIn($userGId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else if (!empty($userEmailId)) {
            // Only attach the provider to the existing account when Google
            // vouches for the address; otherwise anyone who can set their
            // profile e-mail could take the account over.
            if (strcasecmp($profile->emailVerified, $profile->email) !== 0) {
                Session::flash('notificationError', 'An account with this email address already exists. Please log in with your password.');
                return Redirect::to("/");
            }
            $userEmailId->g_id = $profile->identifier;
            $userEmailId->save();
            if ($this->signIn($userEmailId)) {
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
            }
        } else {
            $data = array(
                'u_uniqid' => $this->getUserUniqueId(),
                'g_id' => $profile->identifier,
                'u_name' => $this->random_username($profile->firstName . ' ' . $profile->lastName),
                'u_firstnm' => $profile->firstName,
                'u_lastnm' => $profile->lastName,
                'u_email' => $profile->email ? $profile->email : NULL,
                'u_status' => '1',
            );

            $user = User::create($data);
            $this->signIn($user);

            // send welcome email
            if ($profile->email) {
                welcomeEmail($profile->firstName . ' ' . $profile->lastName, $profile->email);
            }

            Session::flash('notificationSuccess', 'You Are Successfully Registered');
        }
        return Redirect::to("/");
    }

    protected function registerUser() {
        $input = Request::all();

        $rules = array(
            'firstName' => 'required|max:255',
            'lastName' => 'required|max:255',
            'country_hidden' => 'required|numeric',
            'email' => 'required|email|max:255|unique:users,u_email',
            'phone' => 'required|numeric',
            'password' => 'required|min:6',
        );

        $messages = array(
            'firstName.required' => 'First Name field is required',
            'lastName.required' => 'Last Name field is required',
            'country_hidden.required' => 'Country field is required',
            'country_hidden.numeric' => 'Country field must contain numeric value',
            'email.required' => 'Email field is required',
            'email.email' => 'Email field must contain valid email address',
            'phone.required' => 'Mobile Number field is required',
            'phone.numeric' => 'Mobile Number must contain numeric value',
            'password.required' => 'Password field is required',
            'password.min' => 'Password must be at least 6 characters',
        );

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->passes()) {
            $userMain = $this->random_username($input['firstName'] . ' ' . $input['lastName']);
            $data = array(
                'u_uniqid' => $this->getUserUniqueId(),
                'u_name' => $userMain,
                'u_firstnm' => $input['firstName'],
                'u_lastnm' => $input['lastName'],
                'u_email' => $input['email'],
                'u_pass' => Hash::make($input['password']),
                'u_phone' => $input['phone'],
                'u_country' => $input['country_hidden'],
                'u_status' => '1',
            );

            $user = User::create($data);
            $this->signIn($user);

            Session::flash('notificationSuccess', 'You Are Successfully Registered');
            
            // send welcome email
            welcomeEmail($input['firstName'] . ' ' . $input['lastName'], $input['email']);

            $return = array('result' => 'success', 'message' => '<i class="fa fa-check"></i> You Are Successfully Registered', 'data' => '');
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }

        return $return;
    }

    protected function getUserUniqueId() {
        $code = substr(str_shuffle(str_repeat('0123456789', 6)), 0, 6);
        if (User::where('u_uniqid', $code)->exists()) {
            return $this->getUserUniqueId();
        }
        return $code;
    }

    protected function loginUser() {

        $input = Request::all();

        $rules = array(
            'email' => 'required|email',
            'password' => 'required',
        );

        $messages = array(
            'email.required' => 'Email field is required',
            'email.email' => 'Email field must contain valid email address',
            'password.required' => 'Password field is required',
        );

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->passes()) {

            $user = User::where('u_email', $input['email'])->first();

            // Inactive accounts are refused with the same answer as a wrong
            // password, so the form does not disclose which accounts exist.
            if ($user && $user->u_status == '1' && $this->validPassword($user, $input['password'])) {
                $this->signIn($user, !empty($input['remember']));
                Session::flash('notificationSuccess', 'You Are Successfully Logged In');
                $return = array('result' => 'success', 'message' => 'You Are Successfully Logged In', 'data' => '');
            } else {
                $return = array('result' => 'userNotFound', 'message' => 'Wrong Email or Password', 'data' => '');
            }
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }
	    
        return $return;
    }

    protected function forgotUser() {

        $input = Request::all();

        $rules = array(
            'email' => 'required|email',
        );
        $message = array(
            'email.required' => 'Email field is required',
            'email.email' => 'Email field must contain valid email address',
        );
        $validator = Validator::make($input, $rules, $message);

        if ($validator->fails()) {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        } else {
            $user = User::where('u_email', $input['email'])->first();
            if ($user) {
                $resetCode = str_random(60);
                User::where('u_id', $user->u_id)->update(array('reset_password_code' => $this->resetCodeHash($resetCode)));

                try {
                    Mail::send('auth.emails.password', array('code' => $resetCode, 'id' => $user->u_id), function($message) use ($input) {
                        $message->to($input['email'])
                                ->replyTo(env('MAIL_REPLY_TO'), env('MAIL_REPLY_TO_NAME'))
                                ->subject('Reset Password');
                    });
                } catch (\Exception $e) {
                    // the answer must not change when the mail fails
                }
            }

            // The answer is the same whether or not the address is registered.
            $return = array('result' => 'success', 'message' => '', 'data' => '');
        }

        return $return;
    }

    protected function resetPasswordView($id, $code) {

        $user = $this->resetPasswordUser($id, $code);
        if ($user) {
            return view('auth.passwords.reset', compact('id', 'code'));
        } else {
            Session::flash('notificationError', 'Your Reset password link has been expired.');
            return Redirect::route('home');
        }
    }

    protected function resetPassword($id, $code) {

        $input = Request::all();

        $rules = array(
            'password' => 'required|min:6|confirmed',
            'password_confirmation' => 'required',
        );

        $message = array(
            'password.required' => 'Password field is required',
            'password.min' => 'Password must be at least 6 characters',
            'password_confirmation.required' => 'Confirm Password field is required'
        );

        $validator = Validator::make($input, $rules, $message);

        if ($validator->passes()) {
            $user = $this->resetPasswordUser($id, $code);
            if ($user) {
                // Clearing the code in the same statement makes the link
                // single use even when it is submitted twice at once.
                $updated = User::where('u_id', $user->u_id)
                        ->where('reset_password_code', $user->reset_password_code)
                        ->update(array('u_pass' => Hash::make($input['password']), 'reset_password_code' => NULL));

                if ($updated) {
                    Session::flash('notificationSuccess', 'Your Password has been changed successfully.');
                    $return = array('result' => 'success', 'message' => '', 'data' => '');
                } else {
                    Session::flash('notificationError', 'Something Went Wrong..!!Please try again');
                    $return = array('result' => 'error', 'message' => 'Something Went Wrong..!!Please try after refreshing the page', 'data' => '');
                }
            } else {
                Session::flash('notificationError', 'Something Went Wrong..!!Please try again');
                $return = array('result' => 'error', 'message' => 'Something Went Wrong..!!Please try after refreshing the page', 'data' => '');
            }
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }

        return $return;
    }

    public function logout() {
        $config_array = array(
            'base_url' => URL::route('fbAuth', array('auth' => 'auth')),
            "providers" => array(
                "Facebook" => array(
                    "enabled" => true,
                    "keys" => array("id" => env('FB_ID'), "secret" => env('FB_SECRET')),
                    "scope" => "public_profile,email", // optional                    
                ),
                "LinkedIn" => array(
                    "enabled" => true,
                    "keys" => array("key" => env('L_ID'), "secret" => env('L_SECRET')),
                    "scope" => "public_profile,email", // optional
                ),
                "Twitter" => array(
                    "enabled" => true,
                    "keys" => array("key" => env('T_ID'), "secret" => env('T_SECRET')),
                    "scope" => "public_profile,email", // optional                    
                ),
                "google" => array(
                    "enabled" => true,
                    "keys" => array("id" => env('G_ID'), "secret" => env('G_SECRET')),
                    "scope" => "https://www.googleapis.com/auth/userinfo.profile " . // optional
                    "https://www.googleapis.com/auth/userinfo.email", // optional
                ),
            )
        );
        try {
            $oauth = new \Hybrid_Auth($config_array);
            $oauth->logoutAllProviders();
        } catch (\Exception $e) {
            // the provider session is already gone
        }
        Auth::logout();
        Session::flush();
        return Redirect::route('home');
    }

    /**
     * Log the user in and issue a fresh session id, so an id planted before
     * authentication cannot be reused afterwards. Deactivated accounts are
     * refused here so every provider follows the same rule.
     */
    protected function signIn($user, $remember = false) {
        if ($user->u_status != '1') {
            Session::flash('notificationError', 'This account is not active.');
            return false;
        }

        Auth::login($user, $remember);
        Session::regenerate(true);
        return true;
    }

    /**
     * Compare a password with the stored hash. Accounts created before the
     * move to bcrypt still hold a 32 character md5 hash; those are replaced
     * with a bcrypt hash as soon as the password is verified.
     */
    protected function validPassword($user, $password) {
        $stored = $user->u_pass;

        if (!$stored) {
            return false;
        }

        if (strlen($stored) == 32 && md5($password) === $stored) {
            $user->u_pass = Hash::make($password);
            $user->save();
            return true;
        }

        return Hash::check($password, $stored);
    }

    /**
     * Reset links are stored as the hash of the token and its expiry, never
     * the token itself, and stop working an hour after they were sent.
     */
    protected function resetCodeHash($token) {
        return hash('sha256', $token) . '|' . (time() + 3600);
    }

    /**
     * Resolve the account a reset link belongs to, or NULL when the token is
     * wrong, already used or expired.
     */
    protected function resetPasswordUser($id, $token) {
        $user = User::where('u_id', $id)->first();

        if (!$user || !$user->reset_password_code || strpos($user->reset_password_code, '|') === false) {
            return NULL;
        }

        list($hash, $expires) = explode('|', $user->reset_password_code);

        if ($expires < time() || !hash_equals($hash, hash('sha256', $token))) {
            return NULL;
        }

        return $user;
    }

    protected function random_username($string) {
        $pattern = " ";
        $firstPart = strstr(strtolower($string), $pattern, true);
        //$secondPart = substr(strstr(strtolower($string), $pattern, false), 0, 3);
        $secondPart = strstr(strtolower($string), $pattern, false);
        $nrRand = rand(0, 100);

        $username = trim($firstPart) . trim($secondPart) . trim($nrRand);
        if (User::where('u_name', $username)->exists()) {
            return $this->random_username($string);
        }
        return $username;
    }

}
