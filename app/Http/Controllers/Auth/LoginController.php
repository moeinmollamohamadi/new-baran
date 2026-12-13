<?php

namespace App\Http\Controllers\Auth;


use App\Http\Controllers\Controller;
use App\Models\LoginFailedAttemps;
use App\Models\OwnerToken;
use App\Models\RegId;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Kavoshgaran\Auth\Authenticate;
use Kavoshgaran\Exceptions\Auth\MobileNumberIsNotRegisteredException;
use Kavoshgaran\Exceptions\Auth\NumberOfRequestingPasswordIsOverLimitsException;
use Kavoshgaran\Session\AlertManager;
use Kavoshgaran\Validators\Mobile;

class LoginController extends Controller
{
    public function sendTempPass()
    {
        $mobile = en_num(\request('mobile', ''));

        if (!Mobile::validate($mobile)) AlertManager::invalid_mobile();

        $mobile = Mobile::refactor($mobile);

        session()->flashInput(['mobile' => $mobile]);

        try {
            if (!User::isRegistered($mobile)) throw new MobileNumberIsNotRegisteredException();

            if (User::isTempPassLimited($mobile)) throw new NumberOfRequestingPasswordIsOverLimitsException();

            Authenticate::sendTempPassword($mobile);
            AlertManager::temp_pass_sent();
        } catch (MobileNumberIsNotRegisteredException $e) {
            AlertManager::mobile_is_not_registered();
        } catch (NumberOfRequestingPasswordIsOverLimitsException $e) {
            AlertManager::too_much_temp_pass_requested();
        }

        return redirect('login');
    }

    public function sendTempPasswordApp()
    {
        $mobile = en_num(\request('UserName', ''));

        if (!Mobile::validate($mobile)) return json_encode('شماره وارد شده معتبر نیست');

        $mobile = Mobile::refactor($mobile);

        try {
            if (!User::isRegistered($mobile)) throw new MobileNumberIsNotRegisteredException();

            if (User::isTempPassLimited($mobile)) throw new NumberOfRequestingPasswordIsOverLimitsException();

            Authenticate::sendTempPassword($mobile);
        } catch (NumberOfRequestingPasswordIsOverLimitsException $e) {
            return json_encode('رمز عبور برای شما ارسال شده است لطفا منتظر بمانید');
        } catch (MobileNumberIsNotRegisteredException $e) {
            return json_encode('شماره مورد نظر در سامانه ثبت نشده یا بنا به دلایلی امکان ورود وجود ندارد');
        } catch (Exception $exception) {
            return json_encode('خطا در ارتباط با سامانه');
        }

        return 1;
    }

    public function checkSessionApp(Request $request)
    {

        $mobile = en_num($request->UserName);

        if (!Mobile::validate($mobile)) return 0;

        $mobile = Mobile::refactor($mobile);

        $token_geted = $request->token;
        $password = $request->PassWord;
        $reg_id = $request->fcm_token;

        if (empty($password)) return 0;
        if (!User::isRegistered($mobile)) return 0;

        if (!Authenticate::checkPass($mobile, $password)) return 0;

        $token = OwnerToken::query()->where('mobile', $mobile)->first()->token;

        if ($token != $token_geted) return 0;

        RegId::query()->updateOrCreate([
            'Mobile' => $mobile,
            'reg_id' => $reg_id,
        ], [
            'session_id' => session()->getId(),
        ]);

//        $reg_id_row = FcmRegID::query()->where('Mobile', $mobile)->where('reg_id', $reg_id)->first();
//        $reg_id_row->session_id = session()->getId();
//        $reg_id_row->save();

        try {
            Authenticate::loginWithMobileAndPassword($mobile, $password);
        } catch (Exception $e) {

            return -1;
        }

        return redirect('switch');
    }

    public function checkPasswordApp(Request $request)
    {

        $mobile = en_num($request->UserName);

        if (!Mobile::validate($mobile)) return 0;

        $mobile = Mobile::refactor($mobile);
        $password = $request->PassWord;

        if (empty($password)) return 0;
        if (!User::isRegistered($mobile)) return 0;

        if (!Authenticate::checkPass($mobile, $password)) {

            if (User::isRegistered($mobile)) {

                $new_faild_pass = new LoginFailedAttemps;
                $new_faild_pass->Mobile = $mobile;
                $new_faild_pass->date = date("Y-m-d");
                $new_faild_pass->save();
            }

            return 0;
        }

        $token = md5("dsds##rewr34" . rand(2000, 90000));

        if (OwnerToken::query()->where('mobile', $mobile)->exists()) {
            OwnerToken::query()->where('mobile', $mobile)->update(['token' => $token]);
        } else {
            $new_token = new OwnerToken;
            $new_token->token = $token;
            $new_token->mobile = $mobile;
            $new_token->save();
        }

        return json_encode($token);
    }

    public function addRegId(Request $request)
    {
        $FcmToken = $request->FcmToken;

        $mobile = en_num($request->mobile);

        if (!Mobile::validate($mobile)) return 0;

        $mobile = Mobile::refactor($mobile);

        if (!User::isRegistered($mobile)) return 0;

        $is_Exist = RegId::query()->where('Mobile', $mobile)->where('reg_id')->count();

        if ($is_Exist <= 0) {

            $new_send = new RegId;
            $new_send->reg_id = $FcmToken;
            $new_send->Mobile = $mobile;
            $new_send->save();

        }

        return 1;
    }

    public function logout()
    {
        $reg_id = RegId::query()->where('session_id', session()->getId())->first();

        if ($reg_id) $reg_id->delete();

        Auth::logout();

        return redirect('');
    }
}
