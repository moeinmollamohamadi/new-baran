<?php

namespace App\Console\Commands;

use App\Models\Piece;
use App\Models\ProductGrowLevel;
use Illuminate\Console\Command;

class FillPieceGrowLevels extends Command
{
    protected $signature = 'fill:piece_grow_levels';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        foreach (Piece::query()->cursor() as $piece) {

            $level_id = ProductGrowLevel::query()->whereProduct($piece->product_id)->whereGDD($piece->sum_gdd)->value('id');
            $piece->update([
                'last_level_id' => $level_id,
            ]);
        }

        $this->info('done.');

        return 0;
    }
}
