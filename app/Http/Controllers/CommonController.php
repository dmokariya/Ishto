<?php

namespace App\Http\Controllers;

use App\Http\Requests,
    Session,
    URL,
    Request,
    Response,
    Auth,
    DB,
    Mail,
    Twilio,
    App\User,
    Validator;

class CommonController extends Controller {

    public function __construct() {
        //$this->middleware('auth');
        view()->share('title','ishtoapp');
    }
    
    public function upload() {
        if (!Auth::check()) {
            return Response::json(array('result' => 'error', 'message' => 'Please log in to upload files.'));
        }

        $file = Request::file('file') ? Request::file('file') : Request::file('files');

        try {
            if (!$file || !$file->isValid()) {
                return Response::json(array('result' => 'error', 'message' => 'No file was uploaded.'));
            }

            // Only the image types the site actually shows are accepted, and the
            // type is read from the file itself, not from what the browser says.
            $allowedExtensions = array('jpg', 'jpeg', 'png', 'gif');
            $allowedMimes = array('image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif');
            $extension = strtolower($file->getClientOriginalExtension());
            $imageInfo = @getimagesize($file->getRealPath());

            if (!in_array($extension, $allowedExtensions) || !$imageInfo || !isset($allowedMimes[$imageInfo['mime']])) {
                return Response::json(array('result' => 'error', 'message' => 'Only jpg, png and gif images are allowed.'));
            }

            // Five megabytes, the same limit the upload form advertises.
            if ($file->getSize() > 5 * 1024 * 1024) {
                return Response::json(array('result' => 'error', 'message' => 'The image is larger than 5 MB.'));
            }

            $destinationPath = 'uploads/' . (int) Auth::id() . '/';
            if (!is_dir($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            // The name is made here; the name sent by the browser is never used.
            $fileName = str_random(32) . '.' . $allowedMimes[$imageInfo['mime']];
            $file->move($destinationPath, $fileName);

            $filedetail = array();
            $filedetail['path'] = $destinationPath;
            $filedetail['filename'] = $fileName;
        } catch (\Exception $e) {
            return Response::json(array('result' => 'error', 'message' => 'The upload failed.'));
        }

        return Response::json($filedetail);
    }

    public function deleteUpload($file = '', $path = '', $thumbPath = '') {
        if (!Auth::check()) {
            return 'error';
        }

        $filename = Request::get('file') ? Request::get('file') : $file;
        $destinationPath = (Request::get('path') ? Request::get('path') : $path);
        $destinationThumbPath = (Request::get('thumbPath') ? Request::get('thumbPath') : $thumbPath);

        // Only plain names inside uploads/ can be removed, whatever the caller sends.
        $filename = basename($filename);
        if ($filename == '' || !preg_match('/^[A-Za-z0-9._-]+$/', $filename)) {
            return 'error';
        }

        $destinationPath = $this->uploadFolderPath($destinationPath);
        if ($destinationPath === false) {
            return 'error';
        }

        $fullPath = realpath($destinationPath . $filename);
        $uploadsRoot = realpath(public_path('uploads'));
        if ($fullPath !== false && $uploadsRoot !== false && strpos($fullPath, $uploadsRoot . DIRECTORY_SEPARATOR) === 0) {
            \File::delete($fullPath);

            $destinationThumbPath = $this->uploadFolderPath($destinationThumbPath);
            if ($destinationThumbPath !== false) {
                foreach (array('thumb_', 'thumb_list_', 'thumb_home_') as $prefix) {
                    $thumbFile = realpath($destinationThumbPath . $prefix . $filename);
                    if ($thumbFile !== false && strpos($thumbFile, $uploadsRoot . DIRECTORY_SEPARATOR) === 0) {
                        \File::delete($thumbFile);
                    }
                }
            }
        }

        // Only the two profile columns of the logged in user can be cleared, so the
        // table name and the id the browser sends are not used at all.
        $column = Request::get('tableColumn1');
        if (Request::get('withTableRecord') == 'update' && in_array($column, array('u_image', 'cover_img'))) {
            DB::table('users')->where('u_id', Auth::id())->update(array($column => null));
        }

        return 'success';
    }

    // Returns the folder with a trailing slash, or false when it is not inside uploads/.
    private function uploadFolderPath($path) {
        if ($path == '') {
            return false;
        }
        if (substr($path, -1) != '/') {
            $path .= '/';
        }
        if (!preg_match('#^uploads(/[A-Za-z0-9._-]+)*/$#', $path)) {
            return false;
        }
        return $path;
    }


    public function verifyEmail() {
        $input = Request::all();

        // A posted otp is the confirmation step, not a request for a new code.
        if (!empty($input['otp'])) {
            return $this->checkEmailCode($input);
        }

        $rules = array(
            'email' => 'required|email|unique:users,u_email',
        );

        $messages = array(
            'email.required' => 'Email field is required',
            'email.email' => 'Email field must contain valid email address',
        );

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->passes()) {
            $code = $this->verificationCode();
            Session::put('email_verification', array(
                'email' => $input['email'],
                'code' => $code,
                'expires' => time() + 600,
            ));
            Mail::send('auth.emails.emailVerification', ['code' => $code], function ($m) use ($input) {
                $m->to($input['email'], 'User')->subject('Ishto Email Verification Code');
            });
            $return = array('result' => 'success', 'message' => 'Email Sent Successfully');
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }

        return $return;
    }

    public function verifyPhone() {
        $input = Request::all();

        // A posted otp is the confirmation step, not a request for a new code.
        if (!empty($input['otp'])) {
            return $this->checkPhoneCode($input);
        }

        $rules = array(
            'phone' => 'required|numeric',
        );

        $messages = array(
            'phone.required' => 'Mobile Number field is required',
            'phone.numeric' => 'Mobile Number must contain numeric value',
        );

        $validator = Validator::make($input, $rules, $messages);

        if ($validator->passes()) {
            $country = isset($input['country']) ? $input['country'] : '';
            $code = $this->verificationCode();
            $message = 'Your Ishto Verification Code is ' . $code;
            try {
                Twilio::message($country . $input['phone'], $message);
                Session::put('phone_verification', array(
                    'phone' => $input['phone'],
                    'country' => $country,
                    'code' => $code,
                    'expires' => time() + 600,
                ));
                $return = array('result' => 'success', 'message' => 'Message Sent Successfully');
            } catch (\Exception $e) {
                $return = array('result' => 'error', 'message' => 'Invalid Mobile Number', 'data' => '');
            }
        } else {
            $return = array('result' => 'validation_error', 'message' => '', 'data' => $validator->messages());
        }

        return $return;
    }

    /*
     * Codes are kept in the server side session for ten minutes. They are
     * only ever compared here, never sent back to the browser.
     */

    protected function checkEmailCode($input) {
        $pending = Session::get('email_verification');

        if (empty($pending) || $pending['expires'] < time() || !isset($input['email'])
                || $pending['email'] !== $input['email'] || !hash_equals((string) $pending['code'], (string) $input['otp'])) {
            return array('result' => 'error', 'message' => 'Invalid or expired verification code');
        }

        Session::forget('email_verification');
        Session::put('email_verified', $pending['email']);

        return array('result' => 'success', 'message' => 'Email Verified Successfully');
    }

    protected function checkPhoneCode($input) {
        $pending = Session::get('phone_verification');

        if (empty($pending) || $pending['expires'] < time() || !isset($input['phone'])
                || $pending['phone'] !== $input['phone'] || !hash_equals((string) $pending['code'], (string) $input['otp'])) {
            return array('result' => 'error', 'message' => 'Invalid or expired verification code');
        }

        Session::forget('phone_verification');
        Session::put('phone_verified', $pending['country'] . $pending['phone']);

        return array('result' => 'success', 'message' => 'Message Verified Successfully');
    }

    protected function verificationCode() {
        // PHP 5.6 has no random_int(), so the bytes come from openssl instead.
        $bytes = openssl_random_pseudo_bytes(4);
        return (string) (100000 + (hexdec(bin2hex($bytes)) % 900000));
    }

}
