<?php

namespace App\Console\Commands;

use App\Models\Piece;
use App\Models\PieceDailyParameter;
use App\Repository\TempRepository;
use Illuminate\Console\Command;

class StoreRizeshJavane extends Command
{
    protected $signature = 'store:rizesh_javane';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $holes_sarma = [];

        Piece::query()
            ->with('product')
            ->chunk(25, function ($pieces) use ($holes_sarma) {
                foreach ($pieces as $piece) {

                    $sarma = $holes_sarma[$piece->hole_id] ?? TempRepository::sumZirSefrTempInHours($piece->hole_id);

                    if (!$piece->product) continue;

                    $percent = intval($sarma / $piece->product['rizesh']) * 100;

                    if ($percent > 100) $percent = 100;

                    $log = PieceDailyParameter::query()
                        ->where('piece_id', $piece->id)
                        ->where('product_id', $piece->product_id)
                        ->where('date', date('Y-m-d'))
                        ->first();

                    if ($log) {
                        $log->update([
                            'rizesh_javane_probability' => $percent,
                        ]);
                    } else {
                        PieceDailyParameter::query()
                            ->insert([
                                'piece_id' => $piece->id,
                                'product_id' => $piece->product_id,
                                'date' => date('Y-m-d'),
                                'rizesh_javane_probability' => $percent,
                            ]);
                    }
                }

            });

        return 0;
    }
}
