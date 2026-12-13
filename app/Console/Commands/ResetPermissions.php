<?php

namespace App\Console\Commands;

use App\Models\Permission;
use Illuminate\Console\Command;

class ResetPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'authorization:reset-permissions';


    protected $description = 'set default permissions';


    public function __construct()
    {
        parent::__construct();
    }

    public function handle(): int
    {
//        $this->makePermissions('ادمین - دسترسی کامل','admin','دسترسی کامل به تمامی بخش ها');
        Permission::query()->where('slug', 'admin')->delete();

        //view -admin
        $this->makePermissions('ادمین - مشاهده لیست درخواست ها', 'admin-view-requests', '');
        $this->makePermissions('ادمین - مشاهده لیست هشدار ها', 'admin-view-alerts', '');
        $this->makePermissions('ادمین - مشاهده بخش مانیتورینگ', 'admin-view-monitoring', '');
        $this->makePermissions('ادمین - مشاهده لیست کاربران', 'admin-view-users', '');
        $this->makePermissions('ادمین - مشاهده لیست ایستگاه ها', 'admin-view-holes', '');
        $this->makePermissions('ادمین -دریافت خروجی ایستگاه ها', 'admin-export-hole', '');
        $this->makePermissions('ادمین - مشاهده لیست کشاورزان', 'admin-view-owners', '');
        $this->makePermissions('ادمین - مشاهده لیست محصولات', 'admin-view-products', '');
        $this->makePermissions('ادمین - مشاهده لیست کارشناسان', 'admin-view-agricultures', '');
        $this->makePermissions('ادمین - مشاهده لیست متصدیان', 'admin-view-agents', '');
        $this->makePermissions('ادمین - مشاهده لیست توصیه ها', 'admin-view-advices', '');
        $this->makePermissions('ادمین - مشاهده لیست آفات', 'admin-view-pests', '');
        $this->makePermissions('ادمین - مشاهده لیست پیش بینی های عمومی', 'admin-view-public-forecasts', '');
        $this->makePermissions('ادمین - مشاهده لیست پیش بینی های تخصصی', 'admin-view-technical-forecasts', '');
        $this->makePermissions('ادمین - مشاهده لیست یادگیری آنلاین', 'admin-view-online-learnings', '');
        $this->makePermissions('ادمین - مشاهده لیست ادمین ها', 'admin-view-admins', '');
        $this->makePermissions('ادمین - مشاهده لیست گروه ها', 'admin-view-groups', '');
        $this->makePermissions('ادمین - مشاهده لیست مجوز ها', 'admin-view-permissions', '');
        $this->makePermissions('ادمین - مشاهده پیامک های دریافتی', 'admin-view-i-sms', '');
        $this->makePermissions('ادمین - مشاهده پیامک های ارسالی', 'admin-view-o-sms', '');
        $this->makePermissions('ادمین - مشاهده تماس های خروجی', 'admin-view-o-calls', '');
        $this->makePermissions('ادمین - مشاهده قطعات', 'admin-view-pieces', '');
        $this->makePermissions('ادمین - مشاهده دستگاه ها', 'admin-view-devices', '');
        $this->makePermissions('ادمین - مشاهده لیست APIs', 'admin-view-apis', '');
        $this->makePermissions('ادمین - مشاهده محتوای متنی', 'admin-view-TextualContent', '');
        $this->makePermissions('ادمین - مشاهده محتوای تصویری', 'admin-view-ImgContent', '');
        $this->makePermissions('ادمین - مشاهده لیست ارتباطات', 'admin-view-conversations', '');
        $this->makePermissions('ادمین - ادامه مکالمه', 'admin-edit-conversations', '');
        $this->makePermissions('ادمین - مدیریت آبیاری متصدی', 'admin-view-water-management-agent', '');
        $this->makePermissions('ادمین - نمایش گرافیکی وضعیت جوی', 'admin-view-weather-graphics', '');
        $this->makePermissions('ادمین - نمایش سوالات متداول', 'admin-view-question', '');
        $this->makePermissions('ادمین - نمایش قسمت امور مالی', 'admin-view-finance', '');
        $this->makePermissions('ادمین - نمایش قسمت تنظیمات اعلان ها', 'admin-view-notification-settings', '');
        $this->makePermissions('ادمین - نمایش دستگاه های رطوبت خاک', 'admin-view-devices-soil-moisture', '');
        $this->makePermissions('ادمین - نمایش دستگاه های کنترل پمپ', 'admin-view-devices-control-pump', '');
        $this->makePermissions('ادمین - نمایش دستگاه های سطح آب', 'admin-view-devices-water-level', '');
        $this->makePermissions('ادمین - نمایش دستگاه های ردیاب', 'admin-view-devices-gps', '');
        $this->makePermissions('ادمین -پشتیبانی دستگاه های ردیاب', 'admin-support-devices-gps', '');

        $this->makePermissions('ادمین - نمایش آزمایش آب چاه', 'admin-view-water-test', '');
        $this->makePermissions('ادمین - ویرایش آزمایش آب چاه', 'admin-edit-water-test', '');
        $this->makePermissions('ادمین - نمایش مراحل رشد', 'admin-show-grow-level', '');
        $this->makePermissions('ادمین - نمایش کارشناسان خود ثبتنامی', 'admin-registration-agricul', '');
        $this->makePermissions('ادمین - نمایش یادداشت های کشاورز', 'admin-view-notes-owner', '');
        $this->makePermissions('ادمین - نمایش یادداشت های کارشناس', 'admin-view-notes-agriculture', '');
        $this->makePermissions('ادمین - نمایش یادداشت های متصدی', 'admin-view-notes-agent', '');
        $this->makePermissions('ادمین - نمایش آخرین وضعیت ایستگاه ها', 'admin-view-holes-status', '');
        $this->makePermissions('ادمین - امکان ارسال پیامک به اعضا هواکاو', 'admin-members-havakav', '');


        //add -admin
        $this->makePermissions('ادمین - ثبت ایستگاه جدید', 'admin-add-holes', '');
        $this->makePermissions('ادمین - ثبت محصول جدید', 'admin-add-products', '');
        $this->makePermissions('ادمین - مکالمه جدید', 'admin-add-conversations', '');
        $this->makePermissions('ادمین - ثبت آزمایش آب چاه', 'admin-add-water-test', '');

        $this->makePermissions('ادمین - ثبت کشاورز جدید', 'admin-add-owner', '');
        $this->makePermissions('ادمین - ثبت کارشناس جدید', 'admin-add-agricul', '');
        $this->makePermissions('ادمین - ثبت متصدی جدید', 'admin-add-agent', '');
        $this->makePermissions('ادمین - ثبت ادمین جدید', 'admin-add-admin', '');
        $this->makePermissions('ادمین - ثبت مرحله رشد جدید', 'admin-add-grow-level', '');
        $this->makePermissions('ادمین - ثبت api جدید', 'admin-add-api', '');
        $this->makePermissions('ادمین - ثبت  دستگاه جدید', 'admin-add-device', '');
        $this->makePermissions('ادمین - ثبت  باغ جدید برای کشاورز', 'admin-add-piece-owners', '');
        $this->makePermissions('ادمین - ثبت  آفت جدید', 'admin-add-pest', '');
        $this->makePermissions('ادمین - ثبت یادداشت برای کشاورز', 'admin-add-note-owner', '');
        $this->makePermissions('ادمین - ثبت یادداشت برای کارشناس', 'admin-add-note-agriculture', '');
        $this->makePermissions('ادمین - ثبت یادداشت برای متصدی', 'admin-add-note-agent', '');
        $this->makePermissions('ادمین - ثبت دستگاه رطوبت خاک', 'admin-add-devices-soil-moisture', '');
        $this->makePermissions('ادمین - ثبت دستگاه کنترل پمپ', 'admin-add-devices-control-pump', '');
        $this->makePermissions('ادمین - ثبت مقدار بارندگی برای ایستگاه', 'admin-add-rain', '');
        $this->makePermissions('ادمین - ثبت دستگاه سطح آب', 'admin-add-device-water-level', '');
        $this->makePermissions('ادمین - ثبت دستگاه ردیاب', 'admin-add-device-gps', '');
        $this->makePermissions('ادمین -انتصاب کاربر به دستگاه ردیاب', 'admin-add-user-gps', '');

        //edit -admin
        $this->makePermissions('ادمین - ویرایش کشاورز ', 'admin-edit-owner', '');
        $this->makePermissions('ادمین - ویرایش کارشناس ', 'admin-edit-agricul', '');
        $this->makePermissions('ادمین - ویرایش متصدی ', 'admin-edit-agent', '');
        $this->makePermissions('ادمین - ویرایش ادمین ', 'admin-edit-admin', '');
        $this->makePermissions('ادمین - ویرایش محصول ', 'admin-edit-product', '');
        $this->makePermissions('ادمین - ویرایش چاه های api ', 'admin-edit-api-holes', '');
        $this->makePermissions('ادمین - ویرایش اطلاعات api  ', 'admin-edit-api', '');
        $this->makePermissions('ادمین - ویرایش دستگاه ', 'admin-edit-device', '');

        $this->makePermissions('ادمین - ویرایش دستگاه ها', 'admin-edit-devices', '');
        $this->makePermissions('ادمین - ویرایش ایستگاه ها', 'admin-edit-holes', '');
        $this->makePermissions('ادمین - ویرایش کاربران', 'admin-edit-users', '');
        $this->makePermissions('ادمین - ویرایش چند رسانه ای ایستگاه ها', 'admin-edit-holes-media', '');
        $this->makePermissions('ادمین - ویرایش مجموع دما ایستگاه ها', 'admin-edit-holes-sumtemps', '');
        $this->makePermissions('ادمین - ویرایش درخواست', 'admin-edit-requests', '');
        $this->makePermissions('ادمین - ویرایش آفت', 'admin-edit-pest', '');
        $this->makePermissions('ادمین -  ویرایش چاه های کارشناس', 'admin-edit-agriculture-holes', '');
        $this->makePermissions('ادمین -  ویرایش قسمت تنظیمات اعلان ها ', 'admin-edit-notification-settings', '');
        $this->makePermissions('ادمین - ویرایش یادداشت برای کشاورز', 'admin-edit-note-owner', '');
        $this->makePermissions('ادمین - ویرایش یادداشت برای متصدی', 'admin-edit-note-agent', '');
        $this->makePermissions('ادمین - ویرایش یادداشت برای کارشناس', 'admin-edit-note-agriculture', '');
        $this->makePermissions('ادمین - ثبت اطلاعات هواشناسی برای ایستگاه های خاموش', 'admin-add-data-api-hole', '');

        //other -admin
        $this->makePermissions('ادمین - اطلاع رسانی جامع', 'admin-general-inform', '');
        $this->makePermissions('ادمین - عملیات باغبانی ', 'admin-view-tasks-schedule-system', '');


        //view -agricul
        $this->makePermissions('کارشناس - مشاهده لیست توصیه ها', 'agricul-view-advices', '');
        $this->makePermissions('کارشناس - مشاهده لیست ارتباطات', 'agricul-view-conversations', '');
        $this->makePermissions('کارشناس - مشاهده لیست آفت ها', 'agricul-view-drops', '');
        $this->makePermissions('کارشناس - مشاهده لیست درخواست ها', 'agricul-view-requests', '');
        $this->makePermissions('کارشناس - مشاهده لیست ایستگاه ها', 'agricul-view-holes', '');
        $this->makePermissions('کارشناس - مشاهده لیست قطعات', 'agricul-view-pieces', '');
        $this->makePermissions('کارشناس - مشاهده لیست آموزش های مجازی', 'agricul-view-online-learnings', '');
        $this->makePermissions('کارشناس - مشاهده لیست پیش بینی های عمومی', 'agricul-view-public-forecasts', '');
        $this->makePermissions('کارشناس - مشاهده لیست پیش بینی های تخصصی', 'agricul-view-technical-forecasts', '');
        $this->makePermissions('کارشناس - مشاهده محتوامتنی', 'agricul-view-TextualContent', '');


        //export -agricul
        $this->makePermissions('کارشناس - دریافت خروجی ایستگاه ها', 'agricul-export-holes', '');

        //weather -agricul
        $this->makePermissions('کارشناس - مشاهده هواشناسی ایستگاه ها', 'agricul-weather-holes', '');

        //view -agent
        $this->makePermissions('متصدی - مشاهده لیست درخواست ها', 'agent-view-requests', '');
        $this->makePermissions('متصدی - مشاهده لیست توصیه ها', 'agent-view-advices', '');
        $this->makePermissions('متصدی - مشاهده لیست ایستگاه ها', 'agent-view-holes', '');
        $this->makePermissions('متصدی - مشاهده لیست آموزش های مجازی', 'agent-view-online-learnings', '');
        $this->makePermissions('متصدی - مشاهده لیست کشاورزان', 'agent-view-owners', '');
        $this->makePermissions('متصدی - مشاهده لیست قطعات', 'agent-view-pieces', '');
        $this->makePermissions('متصدی - مشاهده لیست هشدارهای ورود', 'agent-view-device-alerts', '');
        $this->makePermissions('متصدی - مشاهده لیست دستگاه ها', 'agent-view-devices', '');
        $this->makePermissions('متصدی - مشاهده لیست معاملات آب ', 'agent-water-transactions', '');
        $this->makePermissions('متصدی - مشاهده لیست گزارشات برق ', 'agent-electrical-events', '');
        $this->makePermissions('متصدی - مشاهده لیست گزارشات پمپ ', 'agent-pump-events', '');
        $this->makePermissions('متصدی - مشاهده لیست نوبت آبیاری کشاورزان ', 'agent-farmers-water-turn', '');
        $this->makePermissions('متصدی - مدیریت ایستگاه ها ', 'agent-management-hole', '');
        $this->makePermissions('متصدی - مشاهده لیست ارتباطات', 'agent-view-conversations', '');
        $this->makePermissions('متصدی - مشاهده وضعیت دزدگیرها', 'agent-view-alarm-holes', '');
        $this->makePermissions('متصدی - مشاهده قبض برق', 'agent-electrical-ticket', '');
        $this->makePermissions('متصدی - مشاهده نفقه', 'agent-view-nafaghe', '');

        //add -agent
        $this->makePermissions('متصدی - ثبت توصیه', 'agent-add-advices', '');
        $this->makePermissions('متصدی - مکالمه جدید', 'agent-add-conversations', '');
        $this->makePermissions('متصدی -  ثبت باغ جدید برای کشاورز', 'agent-add-piece-owners', '');
        $this->makePermissions('متصدی - ثبت نام کشاورز جدید', 'agent-add-owner', '');

        //edit -agent
        $this->makePermissions('متصدی - ویرایش توصیه', 'agent-edit-advices', '');
        $this->makePermissions('متصدی - ادامه مکالمه', 'agent-edit-conversations', '');


        //add -agricul
        $this->makePermissions('کارشناس - ثبت توصیه', 'agricul-add-advices', '');
        $this->makePermissions('کارشناس - مکالمه جدید', 'agricul-add-conversations', '');
        $this->makePermissions('کارشناس - ثبت آفت', 'agricul-add-drops', '');
        $this->makePermissions('کارشناس - ثبت آموزش مجازی', 'agricul-add-online-learnings', '');
        $this->makePermissions('کارشناس - ثبت پیش بینی عمومی', 'agricul-add-public-forecasts', '');
        $this->makePermissions('کارشناس - ثبت پیش بینی تخصصی', 'agricul-add-technical-forecasts', '');


        //edit -agricul
        $this->makePermissions('کارشناس - ویرایش توصیه', 'agricul-edit-advices', '');
        $this->makePermissions('کارشناس - ادامه مکالمه', 'agricul-edit-conversations', '');
        $this->makePermissions('کارشناس - ویرایش آفت', 'agricul-edit-drops', '');
        $this->makePermissions('کارشناس - ویرایش درخواست', 'agricul-edit-requests', '');
        $this->makePermissions('کارشناس - ویرایش قطعه', 'agricul-edit-pieces', '');
        $this->makePermissions('کارشناس - ویرایش آموزش مجازی', 'agricul-edit-online-learnings', '');
        $this->makePermissions('کارشناس - ویرایش پیش بینی عمومی', 'agricul-edit-public-forecasts', '');
        $this->makePermissions('کارشناس - ویرایش پیش بینی تخصصی', 'agricul-edit-technical-forecasts', '');


        //view -api
        $this->makePermissions(' همکار - مدیریت وضعیت پمپ', 'api-management-pump', '');
        $this->makePermissions(' همکار - مشاهده لیست ایستگاه ها', 'api-management-holes', '');
        $this->makePermissions(' همکار - دریافت خروجی از ایستگاه', 'api-export-hole', '');
        $this->makePermissions(' همکار - جزئیات ایستگاه و شناسنامه قطعات', 'api-details-hole', '');
        $this->makePermissions(' همکار - نمایش هوشمندسازی', 'api-weather', '');
        $this->makePermissions(' همکار - امکان روشن و خاموش کردن کنترل پمپ', 'api-off-on-pump', '');
        $this->makePermissions(' همکار - دسترسی به دستگاه سطح آب', 'api-view-device-water-level', '');

        //view-owner
//        $this->makePermissions(' کشاورز - مدیریت آبیاری', 'owner-water-management', '');
        $this->makePermissions(' کشاورز - عملکرد پمپ', 'owners-view-pump-events', '');
        $this->makePermissions(' کشاورز - مدیریت آبیاری باغ', 'owner-view-water-pieces', '');
        return 0;
    }

    protected function makePermissions($name, $slug, $desc)
    {
        $result = Permission::query()
            ->where('slug', $slug)
            ->orWhere('name', $name)
            ->first();

        if ($result) {

            $result->update(
                [
                    'name' => $name,
                    'slug' => $slug,
                    'description' => $desc,
                ]
            );

            return;
        }

        Permission::query()->create(
            [
                'name' => $name,
                'slug' => $slug,
                'description' => $desc,
            ]
        );
    }
}
