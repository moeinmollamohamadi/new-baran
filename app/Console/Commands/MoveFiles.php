<?php

namespace App\Console\Commands;

use App\Models\Owner;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MoveFiles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pasitopasito:move';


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
        foreach (Owner::query()->whereNull('nafaghe_file_id')->get() as $owner) {

            $path = base_path(env('PASSITO' . '/images/catalog/' . $owner->ScanNafagheAdd));

            if (File::exists($path)) {

                $fileId = \App\Models\File::addFile('nafaghe', $path, false);

                $owner->update([

                    'nafaghe_file_id' => $fileId,
                ]);
            }
        }

        return 0;
    }
}
