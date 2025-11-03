<?php

// Create a new helper class in app/Helpers/EmailHelper.php

namespace App\Helpers;


use Illuminate\Support\Facades\Mail;


class EmailHelper

{

    /**

     * Send verification code email

     *

     * @param string $email

     * @param int $verificationCode

     * @return void

     */

    public static function sendVerificationCode($email, $verificationCode)

    {

        try {

            Mail::raw("Your verification code is: $verificationCode", function ($message) use ($email) {

                $message->to($email)->subject('Email Verification Code');
            });
        } catch (\Exception $e) {
            throw new \Exception('Failed to send verification email');
        }
    }
}
