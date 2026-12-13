<?php

namespace App\Console\Commands;

use App\Models\Piece;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavoshgaran\GDD\GDD;

class updateSumGdd extends Command
{
    protected $signature = 'gdd:update_sum';
    protected $description = 'Command description';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $pieces = Piece::query()
            ->whereNotNull('product_id')
            ->whereNotNull('owner_id')
            ->whereNotNull('gdd_date')
            ->cursor();

        foreach ($pieces as $piece) {
            try {
                GDD::update($piece);
            } catch (Exception $e) {
                Log::error($e->getMessage());
            }
        }
    }
}
