<?php

namespace App\Http\Livewire\Auth;

use App\Events\WrongPasswordEnteredEvent;
use App\Models\User;
use Exception;
use Kavoshgaran\Auth\Authenticate;
use Kavoshgaran\Exceptions\Auth\MobileNumberIsNotRegisteredException;
use Kavoshgaran\Exceptions\Auth\NumberOfRequestingPasswordIsOverLimitsException;
use Kavoshgaran\Exceptions\Auth\UserIsNotActiveException;
use Kavoshgaran\Exceptions\Auth\WrongPassException;
use Kavoshgaran\Session\AlertManager;
use Kavoshgaran\Validators\Mobile;
use Livewire\Component;

class Verify extends Component
{
    public $mobile = '';
    public $password = '';

    public $user;

    public function mount()
    {
        $this->mobile = en_num(request('mobile', ''));
dd([
        'step' => 'شروع mount',
        'mobile' => $this->mobile,
        'mobile_valid' => Mobile::validate($this->mobile),
        'is_registered' => User::isRegistered($this->mobile),
    ]);
        try {
            if (!Mobile::validate($this->mobile)) {
                AlertManager::invalid_mobile();
                $this->redirectRoute('login');
            }

            $this->user = User::query()->where('mobile', $this->mobile)->first();

            if (!$this->user && User::isRegistered($this->mobile)) {
                $this->user = User::getOrCreateUserRecord($this->mobile);
            }

            if (!$this->user) {
                AlertManager::mobile_is_not_registered();
                $this->redirectRoute('login');
            }
  dd([
            'step' => 'پیدا کردن کاربر',
            'user' => $this->user,
        ]);
        } catch (Exception $e) {
            return abort(500);
        }
         dd([
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
        ]);

        return;
    }

    public function updated()
    {
        $this->validate();
    }

    public function sendPass()
    {
        try {
            if (!User::isRegistered($this->mobile)) throw new MobileNumberIsNotRegisteredException();

            if (User::isTempPassLimited($this->mobile)) throw new NumberOfRequestingPasswordIsOverLimitsException();

            Authenticate::sendTempPassword($this->mobile);

            AlertManager::temp_pass_sent();

        } catch (MobileNumberIsNotRegisteredException $e) {
            AlertManager::mobile_is_not_registered();
        } catch (NumberOfRequestingPasswordIsOverLimitsException $e) {
            AlertManager::too_much_temp_pass_requested();
        }
    }

    public function verify()
    {
        $this->validate();

        try {

            Authenticate::loginWithMobileAndPassword($this->mobile, $this->password);

            $this->redirect('switch');

        } catch (MobileNumberIsNotRegisteredException $e) {

            AlertManager::mobile_is_not_registered();

        } catch (UserIsNotActiveException $e) {

            AlertManager::user_is_not_active();

        } catch (WrongPassException $e) {

            event(new WrongPasswordEnteredEvent($this->user));

            $this->password = '';

            AlertManager::wrong_password();
        }
    }

    public function render()
    {
        return view('livewire.auth.verify')->layout('layouts.tailwind-auth');
    }

    protected function getRules()
    {
        $min_pass = Authenticate::MIN_PASS_LEN;

        return [
            'password' => "required|string|min:$min_pass",
        ];
    }
}
