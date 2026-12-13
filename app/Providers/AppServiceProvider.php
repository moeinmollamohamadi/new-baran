<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Kavoshgaran\Validators\FloatNum;
use Kavoshgaran\Validators\Mobile;
use Kavoshgaran\Validators\NationalCode;
use Kavoshgaran\Validators\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        $mobile_validation_func = function ($attribute, $value, $parameters, $validator) {
            return Mobile::validate($value);
        };

        $pass_validation_func = function ($attribute, $value, $parameters, $validator) {
            return Password::validate($value);
        };

        $national_code_validation_func = function ($attribute, $value, $parameters, $validator) {
            return NationalCode::validate($value);
        };

        $float_validation_func = function ($attribute, $value, $parameters, $validator) {
            return FloatNum::validate($value);
        };

        Validator::extend('mobile', $mobile_validation_func, 'شماره موبایل وارد شده صحیح نمی باشد!');
        Validator::extend('static_password', $pass_validation_func, 'رمز عبور باید شامل حروف بزرگ و کوچک و علائم نگارشی خاص مثل # و $ باشد!');
        Validator::extend('national_code', $national_code_validation_func, 'کدملی وارد شده معتبر نمی باشد!');
        Validator::extend('float', $float_validation_func, 'مقدار وارد شده باید عدد صحیح یا اعشاری باشد!');

        Paginator::useBootstrap();

        // todo: this two line are TALL paginator!
//        Paginator::defaultView('pagination::default');
//        Paginator::defaultSimpleView('pagination::simple-default');
    }
}
