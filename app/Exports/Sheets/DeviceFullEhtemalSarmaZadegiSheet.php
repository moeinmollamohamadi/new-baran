<?php


namespace App\Exports\Sheets;

use App\Models\Hole;
use DateTime;
use Illuminate\Support\Carbon;
use Kavoshgaran\Frostbite\EmpiricalFrostbiteCalculator;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class DeviceFullEhtemalSarmaZadegiSheet implements FromArray, WithTitle, WithHeadings
{

    /**
     * @var DateTime
     */
    private $from;
    /**
     * @var DateTime
     */
    private $to;
    /**
     * @var int
     */
    private $hole_id;

    public function __construct(int $hole_id, $from = null, $to = null)
    {
        $this->from = $from;
        $this->to = $to;
        $this->hole_id = $hole_id;
    }

    /**
     * @return string
     */
    public function title(): string
    {
        return 'Sarma Zadegi';
    }

    public function headings(): array
    {
        return ['possibility', 'date'];
    }

    public function array(): array
    {
        $arr = [];

        $start = Carbon::parse($this->from);
        $end = Carbon::parse($this->to);

        while ($start->diffInDays($end, true) >= 0) {

            $p = EmpiricalFrostbiteCalculator::calculate(Hole::find($this->hole_id), $start->toDateString());

            $arr[] = [
                $p->hasError() ? $p->getErrorMessage() : $p->getValue()->getPossibility(),
                $start->toDateString(),
            ];

            $start->addDay();
        }

        return $arr;
    }
}
