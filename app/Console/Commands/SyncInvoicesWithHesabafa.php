<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class SyncInvoicesWithHesabafa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'hesabfa:sync-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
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
        foreach (Invoice::query()->whereNotNull('hesabfa_id')->where('hesabfa_id', '!=', 0)->whereIn('status', [Invoice::STATUS_DRAFT, Invoice::STATUS_WAITING_TO_CONFIRM, Invoice::STATUS_CONFIRMED])->get() as $invoice) {
            try {
                $invoice->syncWithHesabfa();
            } catch (\Exception $e) {
                continue;
            }
        }

        return 0;
    }
}
