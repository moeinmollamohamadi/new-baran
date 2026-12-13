<?php


namespace Kavoshgaran\Auth;

use App\Jobs\SendPasswordSmsJob;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Kavoshgaran\Exceptions\Auth\MobileNumberIsNotRegisteredException;
use Kavoshgaran\Exceptions\Auth\UserIsNotActiveException;
use Kavoshgaran\Exceptions\Auth\WrongPassException;

class Authenticate
{
    const MIN_PASS_LEN = 6;
    const MAX_PASS_LEN = 32;

    public static function authenticateWithMobileAndPassword(string $mobile, string $password)
    {
        if (!User::isRegistered($mobile)) throw new MobileNumberIsNotRegisteredException();

        if (!User::isActive($mobile)) throw new UserIsNotActiveException();

        if (!Authenticate::checkPass($mobile, $password)) throw new WrongPassException();

        return User::getOrCreateUserRecord($mobile);
    }

    public static function loginWithMobileAndPassword(string $mobile, string $password)
    {
        $user = self::authenticateWithMobileAndPassword($mobile, $password);

        $user->update(['last_login_at' => now()]);

        Auth::login($user);

        User::regenTempPassword($mobile);
    }

    public static function createTokenWithMobileAndPassword(string $mobile, string $password, string $tokenName)
    {
        $user = self::authenticateWithMobileAndPassword($mobile, $password);

        $user->update(['last_login_at' => now()]);

        $token = $user->createToken($tokenName);

        User::regenTempPassword($mobile);

        return $token;
    }

    public static function checkPass(string $mobile, string $pass): bool
    {
        $user = User::getOrCreateUserRecord($mobile);

        $env = env('DISABLE_PASSWORD', false);

        return $env || Hash::check($pass, $user->password) || $pass == User::getTempPassword($mobile);
    }

    public static function sendTempPassword(string $mobile)
    {
        $plain_password = User::getTempPassword($mobile);

        dispatch(new SendPasswordSmsJob($mobile, $plain_password));

        self::logTempPassSending($mobile);
    }

    protected static function logTempPassSending($mobile)
    {
        $user = User::getOrCreateUserRecord($mobile);

        if (now()->diffInDays($user->last_pass_at) != 0)
            $user->update([
                'last_pass_at' => now(),
                'pass_sent_count' => 1
            ]);

        else
            $user->update([
                'last_pass_at' => now(),
                'pass_sent_count' => $user->pass_sent_count + 1
            ]);
    }
}
