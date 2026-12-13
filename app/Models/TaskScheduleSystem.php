<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Hekmatinasser\Verta\Facades\Verta;
class TaskScheduleSystem extends Model
{
    public $timestamps = false;
    protected $table = 'task_schedule_system';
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
    public function taskProducts()
    {
        return $this->hasMany(TaskScheduleSystemProduct::class, 'task_id');
    }
    public static function getTodayTasks($product_id=null)
    {
        $today = Verta::now();
        $month = $today->month;
        $day = $today->day;

        $tasks_system = TaskScheduleSystem::query()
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

            });

        if ($product_id) {
            $tasks_system->whereHas('taskProducts', function ($query) use ($product_id) {
                $query->where('product_id', $product_id);
            });
        }
        return $tasks_system->get();

    }

}
