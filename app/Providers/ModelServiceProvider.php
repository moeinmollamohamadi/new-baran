<?php

namespace App\Providers;

use App\Models\Admin;
use App\Models\Agent;
use App\Models\Agricul;
use App\Models\Hole;
use App\Models\Owner;
use App\Models\Piece;
use App\Observers\AdminObserver;
use App\Observers\AgentObserver;
use App\Observers\AgriculObserver;
use App\Observers\HoleObserver;
use App\Observers\OwnerObserver;
use App\Observers\PieceObserver;
use Illuminate\Support\ServiceProvider;

class ModelServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Hole::observe(HoleObserver::class);
        Admin::observe(AdminObserver::class);
        Owner::observe(OwnerObserver::class);
        Agent::observe(AgentObserver::class);
        Agricul::observe(AgriculObserver::class);
        Piece::observe(PieceObserver::class);
    }
}
