<?php

namespace App\Http\Livewire\Admin\Forms;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Agricul;
use App\Models\BasketItem;
use App\Models\CopmpanyApi;
use App\Models\Developer;
use App\Models\File;
use App\Models\Owner;
use App\Models\Township;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Intervention\Image\Facades\Image;
use Kavoshgaran\Services\UserNotificationsConfigService;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditUser extends Component
{
    use WithFileUploads;

    public $user;
    public $photo;
    public $info = 2;
    public $gender = 0;
    public $first_name = '';
    public $last_name = '';
    public $national_code = '';
    public $birth_day = '';
    public $address = '';
    public $township = 47;
    public $state = 'کرمان';
    public $postal_code = '';

    public $mobile = '';
    public $username = '';
    public $new_password = '';
    public $new_password_confirmation = '';
    public $old_password = '';

    public $notifications_config = [];


    protected $listeners = [
        'setBirthDay',
    ];

    public function mount(User $user)
    {
        $this->user = $user;

        $this->mobile = $this->user->mobile ?? '';
        $this->gender = $this->user->gender ?? 0;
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

    public function storePassword()
    {
        $this->validate([
            'new_password' => 'bail|nullable|string|confirmed|min:8|max:32|static_password',
        ]);


        $this->user->update(['password' => Hash::make($this->new_password)]);
        $this->new_password = '';
        $this->new_password_confirmation = '';

        $this->user->refresh();
        $this->emitSelf('saved');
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

    public function storeNotificationsConfig()
    {
        $this->validate([
            'notifications_config.*.push' => 'required|boolean',
            'notifications_config.*.sms' => 'required|boolean',
            'notifications_config.*.call' => 'required|boolean',
        ]);

        UserNotificationsConfigService::setConfig($this->user['id'], $this->notifications_config);
        $this->emitSelf('saved');
    }

    public function storePicture()
    {
        $this->validate([
            'photo' => 'nullable|image',
        ]);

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
        $this->redirectRoute('nAdmin.edit-user', $this->user);
    }

    public function storeIdentity()
    {
        $this->validate([
            'gender' => 'required',
            'first_name' => 'required|string',
            'last_name' => 'required|string',
            'birth_day' => 'required|string',
            'national_code' => 'nullable|string|national_code',
            'username' => ['nullable', 'string', 'min:5', 'max:32', Rule::unique('users', 'username')->ignore($this->user->id)],
        ]);

        $this->user->update([

            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'birth_day' => $this->birth_day,
            'username' => $this->username,
            'national_code' => $this->national_code,
            'gender' => $this->gender,
        ]);

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    public function storeAddress()
    {
        $this->validate([
            'address' => 'nullable|string',
            'postal_code' => 'nullable|string',
        ]);

        $this->user->update([

            'address' => $this->address,
            'postal_code' => $this->postal_code,
            'township_id' => $this->township,
        ]);

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    public function storeMobile()
    {
        $this->validate([
            'mobile' => [
                'required',
                'string',
                'mobile',
                Rule::unique('users', 'mobile')->ignore($this->user->id)
            ],
        ]);

        DB::beginTransaction();

        Owner::query()->where('Mobile1', $this->mobile)->update(['Mobile1' => $this->mobile]);
        Owner::query()->where('Mobile2', $this->mobile)->update(['Mobile2' => $this->mobile]);
        Admin::query()->where('Mobile', $this->mobile)->update(['Mobile' => $this->mobile]);
        Agent::query()->where('Mobile', $this->mobile)->update(['Mobile' => $this->mobile]);
        Agricul::query()->where('Mobile', $this->mobile)->update(['Mobile' => $this->mobile]);
        Developer::query()->where('phone', $this->mobile)->update(['phone' => $this->mobile]);
        CopmpanyApi::query()->where('contact_mobile', $this->mobile)->update(['contact_mobile' => $this->mobile]);
        BasketItem::query()->where('user_mobile', $this->mobile)->update(['user_mobile' => $this->mobile]);

        $this->user->update([
            'mobile' => $this->mobile,
        ]);

        DB::commit();

        $this->user->refresh();
        $this->emitSelf('saved');
    }

    public function render()
    {

        return view('livewire.admin.forms.edit-user', [

        ])
            ->layout('layouts.tailwind-admin');

    }
}
