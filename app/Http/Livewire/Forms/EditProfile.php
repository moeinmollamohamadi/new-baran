<?php

namespace App\Http\Livewire\Forms;

use App\Models\File;
use App\Models\Township;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image;
use Kavoshgaran\Auth\Authenticate;
use Kavoshgaran\Services\UserNotificationsConfigService;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditProfile extends Component
{
    use WithFileUploads;

    public $user;
    public $photo;
    public $info = 2;
    public $first_name = '';
    public $last_name = '';
    public $national_code = '';
    public $birth_day = '';
    public $address = '';
    public $township = 47;
    public $state = 'کرمان';
    public $postal_code = '';

    public $username = '';
    public $new_password = '';
    public $new_password_confirmation = '';
    public $verify_code = '';

    public $notifications_config = [];


    protected $listeners = [
        'setBirthDay',
    ];

    public function mount()
    {

        $this->user = auth()->user();

        $this->gender = $this->user->gender ?? 1;
        $this->first_name = $this->user->first_name ?? '';
        $this->last_name = $this->user->last_name ?? '';
        $this->national_code = $this->user->national_code ?? '';
        $this->address = $this->user->address ?? '';
        $this->postal_code = $this->user->postal_code ?? '';
        $this->birth_day = $this->user->birth_day ?? date('Y-m-d');
        $this->username = $this->user->username ?? '';
        $this->township = $this->user->township_id ?? 47;

        $this->state = Township::query()->find($this->township)->state;

        $this->photo = null;

        $this->notifications_config = UserNotificationsConfigService::getConfig($this->user['id']);

    }

    public function setBirthDay($unix)
    {
        $this->birth_day = date('Y-m-d', (int)substr($unix, 0, -3));
    }

    public function deleteProfilePhoto()
    {
        $this->user->update(['photo_id' => 0]);
        $this->user->refresh();
    }

    public function updated()
    {
        $this->validate();
    }

    public function storeNotificationsConfig()
    {
        $this->validate();
        UserNotificationsConfigService::setConfig($this->user['id'], $this->notifications_config);
        $this->emitSelf('saved');
    }

    public function storePicture()
    {
        $this->validate();

        $photoid = $this->user->photo_id ?? null;

        if ($this->photo) {

            Image::make($this->photo->getRealPath())->resize(500, 500)->save();
            $photoid = File::addFile('user-profile', $this->photo->getRealPath());
        }

        $this->user->update([

            'photo_id' => $photoid,
        ]);

        $this->user->refresh();
        $this->emitSelf('saved');
//        $this->redirectRoute('nAdmin.profile');
    }

    public function storeIdentity()
    {
        $this->validate();

        $this->user->update([

            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'birth_day' => $this->birth_day,
            'username' => $this->username,
        ]);

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    public function storeAddress()
    {
        $this->validate();

        $this->user->update([

            'address' => $this->address,
            'postal_code' => $this->postal_code,
            //'township_id' => $this->township,
        ]);

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    public function sendCode()
    {
        if (User::isTempPassLimited($this->user->mobile)) {
            $this->addError('verify_code', 'دریافت کد اعتبار سنجی به محدودیت روزانه خود رسیده است!');
            return;
        }


        Authenticate::sendTempPassword($this->user->mobile);

        $this->user->refresh();
        $this->emitSelf('sent');
    }

    public function storePassword()
    {
        $this->validate([
            'new_password' => 'bail|nullable|string|confirmed|min:8|max:32|static_password',
            'verify_code' => 'required',
        ]);

        if (User::getTempPassword($this->user->mobile) != $this->verify_code) {
            $this->addError('verify_code', 'کد اعتبار سنجی صحیح نمی باشد!');
            return;
        }

        $this->user->update(['password' => Hash::make($this->new_password)]);
        $this->new_password = '';
        $this->new_password_confirmation = '';

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    protected function getRules()
    {

        return [
            'photo' => 'nullable|image',

            'notifications_config.*.push' => 'required|boolean',
            'notifications_config.*.sms' => 'required|boolean',
            'notifications_config.*.call' => 'required|boolean',

            'first_name' => 'string',
            'last_name' => 'string',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'national_code' => 'nullable|string|national_code',

            'username' => ['nullable', 'string', 'min:5', 'max:32', Rule::unique('users', 'username')->ignore(auth()->id())],
        ];
    }
}
