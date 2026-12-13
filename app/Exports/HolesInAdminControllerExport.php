<?php

namespace App\Exports;

use App\Models\Hole;
use App\Models\Township;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HolesInAdminControllerExport implements FromCollection, WithHeadings
{
    /**
     * @return Collection
     */
    public function collection()
    {

        return Hole::all()->map(function ($item) {

            $town = Township::query()->find($item->township_id);

            if ($town) {
                $item['stats'] = $town->state;
                $item['township'] = $town->name;
            }

            return $item;
        });
    }

    public function headings(): array
    {
        return array_merge(array_keys(Hole::query()->first()->toArray()), ['state', 'township']);
    }
}
