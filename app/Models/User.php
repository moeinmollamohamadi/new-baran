<?php

namespace App\Models;

use App\Events\Invoice\InvoiceCreated;
use App\Http\Integrations\Hesabfa\HesabfaConnector;
use App\Http\Integrations\Hesabfa\Requests\HesabfaSaveContactRequest;
use App\Traits\ACLWildcardsTrait;
use App\Traits\UsersTrait;
use Carbon\Carbon;
use DateTime;
use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Kavoshgaran\Hesabfa\HesabfaApi;
use Kavoshgaran\Validators\Mobile;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, UsersTrait, ACLWildcardsTrait, HasApiTokens;

    protected $guarded = [
        'id',
    ];

    protected $hidden = [
        'password', 'password_admin',
    ];

    protected $casts = [
        'last_login_at' => 'datetime',
        'last_password_at' => 'datetime',
        'birth_day' => 'datetime',
        'is_active' => 'bool',
        'gender' => 'bool',
        'notifications_config' => 'array',
    ];

    public static function isRegistered(string $mobile): bool
    {
        $mobile = Mobile::refactor($mobile);

        if (Admin::query()->where('Mobile', $mobile)->exists()) return true;
        if (Agent::query()->where('Mobile', $mobile)->exists()) return true;
        if (Agricul::query()->where('Mobile', $mobile)->exists()) return true;
        if (Owner::query()->where('Mobile1', $mobile)->orWhere('Mobile2', $mobile)->exists()) return true;
        if (CopmpanyApi::query()->where('contact_mobile', $mobile)->exists()) return true;
        if (Developer::query()->where('phone', $mobile)->exists()) return true;

        return false;
    }

    public static function getTempPassword($mobile)
    {
        return Cache::remember("user_by_mobile_{$mobile}::temp_password", 10 * 60, function () {
            return rand(100000, 999999);
        });
    }

    public static function regenTempPassword($mobile)
    {
        Cache::put("user_by_mobile_{$mobile}::temp_password", rand(100000, 999999), 10 * 60);
    }

    public static function isTempPassLimited($mobile): bool
    {

        $user = self::getOrCreateUserRecord($mobile);
        if (!$user->last_pass_at) return false;
        if (Carbon::parse($user->last_pass_at)->diffInDays(now(), false) != 0) return false;
        if ($user->pass_sent_count <= 9) return false;

        return true;
    }

    public static function getOrCreateUserRecord(string $mobile)
    {
        $user = User::query()->where(['mobile' => $mobile])->first();

        if ($user) return $user;

        return User::query()->create([
            'mobile' => $mobile,
        ]);
    }

    public static function isActive(string $mobile)
    {
        return self::query()->where('mobile', $mobile)->value('is_active') == true;
    }

    public function getConversationWith($user)
    {
        return Conversation::query()
            ->where([
                ['user_id', $this->id],
                ['contact_id', $user->id],
            ])
            ->orWhere([
                ['user_id', $user->id],
                ['contact_id', $this->id],
            ])
            ->first()
            ??
            Conversation::query()->create([
                'user_id' => $this->id,
                'contact_id' => $user->id,
            ]);
    }

    public function getBudgetAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (1+`tax`-`discount`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (1+`tax`-`discount`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    public function getDiscountAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`discount`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`discount`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    public function getTaxAttribute()
    {
        $sum = 0;
        $sum += InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`tax`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_BUY)->value('sum');
        $sum -= InvoiceItem::query()->selectRaw('sum(`unit_price` * `quantity` * (`tax`)) as sum')->whereNull('invoice_id')->where('user_id', $this['id'])->where('type', InvoiceItem::TYPE_SALE)->value('sum');

        return $sum;
    }

    /**
     * @throws Exception
     */
    public function withdraw()
    {
        $types = InvoiceItem::query()
            ->selectRaw('distinct type')
            ->where('user_id', $this->id)
            ->whereNull('invoice_id')
            ->pluck('type');

        foreach ($types as $type) {

            DB::beginTransaction();

            $invoice = Invoice::query()
                ->create([
                    'rest' => 0,
                    'paid' => 0,
                    'status' => Invoice::STATUS_DRAFT,
                    'type' => $type,
                    'user_id' => $this->id,
                ]);

            InvoiceItem::query()
                ->where('user_id', $this->id)
                ->whereNull('invoice_id')
                ->where('type', $type)
                ->update([
                    'invoice_id' => $invoice->id,
                ]);

            DB::commit();

            event(new InvoiceCreated($invoice->id));
        }
    }

    public function toggleActivation()
    {
        $this->update(['is_active' => !$this->is_active]);
    }

    public function getActivationStatusText()
    {
        return $this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function getActivationToggleStatusText()
    {
        return !$this->is_active ? 'فعال' : 'غیرفعال';
    }

    public function lastLogin()
    {
        return $this->last_login_at ?? null;
    }

    public function getUID()
    {
        return md5("{$this->id}:{$this->mobile}");
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo_id ? File::getFileUrl($this->photo_id) : url('images/profile.png');
    }

    public function getNameAttribute(): string
    {
        return ($this->first_name ? "{$this->first_name} {$this->last_name}" : null) ?? $this->getOwnerName() ?? $this->getAdminName() ?? $this->getAgentName() ?? $this->getAgriculName() ?? $this->getApiName() ?? $this->getOwnerWorkerName() ?? 'کاربر ناشناس';
    }

    public function getOwnerName()
    {
        $admin = $this->owners()->first();

        if ($admin) return $admin->full_name;
    }

    public function owners()
    {
        return $this->hasMany(Owner::class, 'Mobile1', 'mobile');
    }

    public function getAdminName()
    {
        $admin = $this->admin()->first();

        if ($admin) return $admin->full_name;
    }

    public function admin()
    {
        return $this->hasOne(Admin::class, 'Mobile', 'mobile');
    }

    public function getAgentName()
    {
        $admin = $this->agent;

        if ($admin) return $admin->full_name;
    }

    public function agent()
    {
        return $this->hasOne(Agent::class, 'Mobile', 'mobile');
    }

    public function getAgriculName()
    {
        $admin = $this->agricul;

        if ($admin) return $admin->full_name;
    }

    public function agricul()
    {
        return $this->hasOne(Agricul::class, 'Mobile', 'mobile');
    }

    public function getApiName()
    {
        return $this->api()->value('contact_name');
    }

    public function api()
    {
        return $this->hasOne(CopmpanyApi::class, 'contact_mobile', 'mobile');
    }

    public function getOwnerWorkerName()
    {
        $admin = $this->ownerAgents()->first();

        if ($admin) return $admin->WorkerFLname;
    }

    public function ownerAgents()
    {
        return $this->hasMany(Owner::class, 'Mobile2', 'mobile');
    }

    public function isOwner()
    {
        return $this->owners()->exists();
    }

    public function isOwnerWorker()
    {
        return $this->ownerAgents()->exists();
    }

    public function isAgent()
    {
        return $this->agent()->exists();
    }

    public function isAgricul()
    {
        return $this->agricul()->exists();
    }

    public function isAdmin()
    {
        return $this->admin()->exists();
    }

    public function isApiCompany()
    {
        return $this->api()->exists();
    }

    /**
     * @throws Exception
     */
    public function getHesabfaCodeAttribute($code)
    {
        $contact = $this->toHesabfaContactData();
        $key = "users:{$this->id}:hesabfa:code555";

//        return Cache::remember($key, 15, function () use ($contact) {
//            $connector = new HesabfaConnector();
//            $req = new HesabfaSaveContactRequest($contact);
//            $resp = $connector->send($req);
//
//
//            if ($resp->successful()) {
//                $res = $resp->json();
//
//                if (!$res['Success']) {
//                    Log::error($res["ErrorMessage"], $res);
//                    throw new Exception($res["ErrorMessage"]);
//                }
//
//                $this->update(['hesabfa_code' => $res['Result']['Code']]);
//            }
//        });

        return '';
    }

    public function toHesabfaContactData(): array
    {
        $firstname = (string) Str::of($this->name)->before(" ");
        $lastname = (string) Str::of($this->name)->after(" ");

        $data = [
            'Name' => $this->name,
            'FirstName' => $this->first_name ?? $firstname,
            'LastName' => $this->last_name ?? $lastname,
            'ContactType' => HesabfaApi::USER_TYPE_REAL,
            'NodeFamily' => 'اشخاص',
        ];

        if ($this->national_code) $data['NationalCode'] = $this->national_code;

        return $data;
    }

}
