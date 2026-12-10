<?php

declare(strict_types=1);

namespace Modules\Warehouse\Traits;

use App\Models\Auth\User;
use Illuminate\Support\Facades\Hash;
use Modules\Warehouse\Jobs\Api\SendUserResetTokenMailJob;

trait UserPasswordResetDetails
{

    /**
     * Return Api JSON Response
     * @param User $user 
     * @return String
     */
    public function generateOTP(
        User $user
    ): string {

        $token = $this->generateCode();

        $user->update([
            'otp_code' => $token
        ]);

        return $token;
    }

    /**
     * Generate and send OTP to user
     * @param String $email
     * @return Boolean
     */
    public function generateAndSendOTP(String $email): bool
    {
        if (User::where('email', $email)->exists()) {
            $user = User::where('email', $email)->first();

            $token = $this->generateOTP($user);

            # Send Email
            SendUserResetTokenMailJob::dispatch($user, $token);

            return true;
        }
        return false;
    }

    /**
     * Remove user OTP code from database
     * @param String $email
     * @return Boolean
     */
    public function removeUserOTPDate(String $email)
    {
        if (User::where('email', $email)->exists()) {

            User::where('email', $email)->update([
                'otp_code' => null
            ]);

            return true;
        }
        return false;
    }

    /**
     * Verify User OTP in database
     * @param String $email
     * @param String $otp
     * @return Boolean
     */
    public function verifyUserOTP(
        string $email,
        string $otp
    ) {
        return (User::where('email', $email)->where('otp_code', $otp)->exists()) ? true : false;
    }

    /**
     * Reset User Password in database
     * @param String $email
     * @param String $otp
     * @param String $password
     * @return Boolean
     */
    public function resetUserPassword(
        string $email,
        string $otp,
        string $password,
    ) {
        if (User::where('email', $email)->where('otp_code', $otp)->exists()) {

            User::where('email', $email)->where('otp_code', $otp)->update([
                'otp_code' => null,
                'password' => Hash::make($password),
            ]);

            return true;
        }
        return false;
    }

    /**
     * Reset User Password without otp in database
     * @param String $email
     * @param String $password
     * @return Boolean
     */
    public function resetUserPasswordWithoutOTP(
        string $email,
        string $password,
    ) {
        if (User::where('email', $email)->exists()) {

            User::where('email', $email)->update([
                'otp_code' => null,
                'password' => Hash::make($password),
            ]);

            return true;
        }
        return false;
    }

    /**
     * Change Current User Password
     * @param String $email
     * @param String $current_password
     * @param String $new_password
     * @return Array
     */
    public function changeUserPassword(
        string $email,
        string $current_password,
        string $new_password
    ): array {

        $user = User::where('email', $email)->first();

        if (!$user) {
            return [
                'status' => false,
                'error' => trans("auth.failed")
            ];
        }

        # Make password visible
        $user->makeVisible('password');

        if (!Hash::check($current_password, $user->password)) {
            return [
                'status' => false,
                'error' => trans("auth.failed")
            ];
        } else {
            User::where('email', $email)->update([
                'password' => Hash::make($new_password),
            ]);

            return [
                'status' => true,
                'error' => null
            ];
        }
    }

    /**
     * Generate OTP Random String
     * @return String
     */
    private function generateCode(): string
    {
        return rand(100, 999) . '-' . rand(1000, 9999) . '-' . rand(10, 100);
    }
}
