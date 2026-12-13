<?php

namespace App\Models;

use Hekmatinasser\Verta\Facades\Verta;
use Illuminate\Database\Eloquent\Model;

class TaskScheduleUser extends Model
{
    public $timestamps = false;
    protected $table = 'task_schedule_user';
    protected $guarded = [];
    public function jalaliMonthName($month)
    {
        $months = [
            1 => 'فروردین',
            2 => 'اردیبهشت',
            3 => 'خرداد',
            4 => 'تیر',
            5 => 'مرداد',
            6 => 'شهریور',
            7 => 'مهر',
            8 => 'آبان',
            9 => 'آذر',
            10 => 'دی',
            11 => 'بهمن',
            12 => 'اسفند',
        ];

        return $months[$month] ?? null;
    }
    public static function getTodayTasks()
    {
        $today = Verta::now();
        $month = $today->month;
        $day = $today->day;

        $tasks_system = TaskScheduleUser::query()
            ->orderBy('is_active', 'desc')
            ->orderBy('id', 'desc')
            ->where(function ($query) use ($month, $day) {

                // تکرار سالانه
                $query->where(function ($query) use ($month, $day) {
                    $query->where('repetition', 365)
                        ->where(function ($query) use ($month, $day) {
                            $query->where('month_start', '<', $month)
                                ->orWhere(function ($query) use ($month, $day) {
                                    $query->where('month_start', $month)
                                        ->where('day_start', '<=', $day);
                                });
                        })
                        ->where(function ($query) use ($month, $day) {
                            $query->where('month_end', '>', $month)
                                ->orWhere(function ($query) use ($month, $day) {
                                    $query->where('month_end', $month)
                                        ->where('day_end', '>=', $day);
                                });
                        });
                })

                    // تکرار ماهانه
                    ->orWhere(function ($query) use ($day) {
                        $query->where('repetition', 30)
                            ->where('day_start', '<=', $day)
                            ->where('day_end', '>=', $day);
                    });

            })
            ->get();
        return $tasks_system;

    }
    public static function getType($task_type_id)
    {

        $type=TaskType::query()->find($task_type_id);
        return $type?$type->name:'--';

    }
    public static function getItem($task_item_id)
    {

        $item=TaskItems::query()->find($task_item_id);
        return $item?$item->name:'--';

    }

}
