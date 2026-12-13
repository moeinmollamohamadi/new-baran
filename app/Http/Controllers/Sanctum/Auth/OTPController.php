<?php

namespace App\Http\Controllers\Sanctum\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Kavoshgaran\Auth\Authenticate;
use Kavoshgaran\Exceptions\Auth\MobileNumberIsNotRegisteredException;
use Kavoshgaran\Exceptions\Auth\NumberOfRequestingPasswordIsOverLimitsException;
use Kavoshgaran\Validators\Mobile;

class OTPController extends Controller
{
    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function requestMobileOTP(Request $request): JsonResponse
    {
        $input = $request->validate(
            [
                'mobile' => 'required|mobile',
            ],
            [
                'mobile.required' => 'شماره موبایل وارد نشده است!',
                'mobile.mobile' => 'شماره موبایل وارد شده صحیح نیست!',
            ]
        );

        $mobile = en_num($input['mobile']);
        $mobile = Mobile::refactor($mobile);

        try {
            if (!User::isRegistered($mobile)) throw new MobileNumberIsNotRegisteredException();
            if (User::isTempPassLimited($mobile)) throw new NumberOfRequestingPasswordIsOverLimitsException();

            Authenticate::sendTempPassword($mobile);

        } catch (MobileNumberIsNotRegisteredException $e) {

            return response()->json(['message' => 'این شماره موبایل ثبت نام نگردیده است!'], 422);

        } catch (NumberOfRequestingPasswordIsOverLimitsException $e) {

            return response()->json(['message' => 'حداکثر تعداد درخواست رمز یکبار مصرف در 24 ساعت گذشته تکمیل شده است!'], 422);
        }

        return response()->json(null);
    }
}
