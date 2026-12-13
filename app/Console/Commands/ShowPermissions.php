<?php

namespace App\Console\Commands;

use App\Http\Models\Group;
use App\Http\Models\Permission;
use Exception;
use Illuminate\Console\Command;

class ShowPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:show {--group=}';


    protected $description = 'Show all database permissions or the permissions for a specific group';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        try {
            $groupParameter = $this->option('group');

            if ($groupParameter) {
                if (is_numeric($groupParameter)) {
                    $group = Group::query()->find((int)$groupParameter);
                } elseif (is_string($groupParameter)) {
                    $group = Group::query()->where('slug', $groupParameter)->first();
                }

                if (is_null($group)) {
                    $this->error('Group does not exist!');

                    return;
                }

                $permissions = $group->permissions->map(function ($permission) {
                    return [
                        'permission' => $permission->name,
                        'slug' => $permission->slug,
                        'description' => $permission->description,
                    ];
                });
                $this->info('Showing ' . $group->name . ' permissions:');
            } else {
                $this->info('Displaying all permissions:');
                $permissions = Permission::all(['name', 'slug', 'description']);
            }

            $headers = ['Permission', 'Slug', 'Description'];

            if ($permissions->count() == 0) {
                $this->alert('No permissions found.');

                return;
            }
            $this->table($headers, $permissions->toArray());
        } catch (Exception $exception) {
            $this->error('Something went wrong.');
        }
    }
}
