<?php

namespace App\Http\Controllers\Sanctum\Auth;

use App\Events\WrongPasswordEnteredEvent;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Kavoshgaran\Auth\Authenticate;
use Kavoshgaran\Exceptions\Auth\MobileNumberIsNotRegisteredException;
use Kavoshgaran\Exceptions\Auth\UserIsNotActiveException;
use Kavoshgaran\Exceptions\Auth\WrongPassException;
use Kavoshgaran\Validators\Mobile;
use Laravel\Sanctum\PersonalAccessToken;

class TokenController extends Controller
{
    public function createTokenWithMobileOTP(Request $request)
    {
        $input = $request->validate(
            [
                'mobile' => 'required|mobile',
                'code' => 'required|string|size:6',
            ],
            [
                'mobile.required' => 'شماره موبایل وارد نشده است!',
                'mobile.mobile' => 'شماره موبایل وارد شده صحیح نیست!',
                'code.required' => 'گذرواژه وارد نشده است!',
                'code.size:6' => 'گذرواژه باید 6 حرف باشد!',
            ]
        );

        $mobile = en_num($input['mobile']);
        $mobile = Mobile::refactor($mobile);

        try {

            $token = Authenticate::createTokenWithMobileAndPassword($mobile, $input['code'], $request->userAgent());

        } catch (MobileNumberIsNotRegisteredException $e) {

            return response()->json(['message' => 'این شماره موبایل ثبت نام نگردیده است!'], 422);

        } catch (UserIsNotActiveException $e) {

            return response()->json(['message' => 'حساب کاربری غیرفعال است!'], 422);

        } catch (WrongPassException $e) {

            event(new WrongPasswordEnteredEvent(User::getOrCreateUserRecord($mobile)));

            return response()->json(['message' => 'نام کاربری یا کلمه عبور صحیح نیست!'], 422);
        }

        return response()->json(['token' => $token->plainTextToken]);
    }

    public function createTokenWithPassword(Request $request)
    {
        $input = $request->validate(
            [
                'mobile' => 'required|mobile',
                'password' => 'required|string|min:8',
            ],
            [
                'mobile.required' => 'شماره موبایل وارد نشده است!',
                'mobile.mobile' => 'شماره موبایل وارد شده صحیح نیست!',
                'password.required' => 'گذرواژه وارد نشده است!',
                'password.min:8' => 'گذرواژه باید حداقل 8 حرف باشد!',
            ]
        );

        $mobile = en_num($input['mobile']);
        $mobile = Mobile::refactor($mobile);

        try {

            $token = Authenticate::createTokenWithMobileAndPassword($mobile, $input['password'], $request->userAgent());

        } catch (MobileNumberIsNotRegisteredException $e) {

            return response()->json(['message' => 'این شماره موبایل ثبت نام نگردیده است!'], 422);

        } catch (UserIsNotActiveException $e) {

            return response()->json(['message' => 'حساب کاربری غیرفعال است!'], 422);

        } catch (WrongPassException $e) {

            event(new WrongPasswordEnteredEvent(User::getOrCreateUserRecord($mobile)));

            return response()->json(['message' => 'نام کاربری یا کلمه عبور صحیح نیست!'], 422);

        }

        return response()->json(['token' => $token->plainTextToken]);
    }

    public function validateToken(): JsonResponse
    {
        return response()->json(null);
    }

    public function deleteToken(Request $request)
    {
        $input = $request->validate([
            'id' => 'required',
        ]);

        $token = PersonalAccessToken::query()->where('id', $input['id'])->where('tokenable_id', auth()->id())->first();

        if (!$token) return response()->json([
            'message' => 'توکن یافت نشد!'
        ], 422);

        $token->delete();

        return response()->json(null);
    }

    public function deleteAllTokens()
    {
        PersonalAccessToken::query()->where('tokenable_id', auth()->id())->delete();

        return response()->json(null);
    }

    public function updateTokenFCMId()
    {

    }

    public function updateTokenWebPushId()
    {

    }
}
