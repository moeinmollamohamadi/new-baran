<?php


namespace App\Traits;


use Exception;
use Illuminate\Support\Facades\Log;

trait TryCatchLogError
{
    private function tryCatchLogError(callable $callable)
    {
        try {

            $callable();
        } catch (Exception $e) {

            Log::error($e->getMessage() . " in " . $e->getFile() . " at line : " . $e->getLine() . "\n" . $e->getTraceAsString());
        }
    }
}
