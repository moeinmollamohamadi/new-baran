<?php

namespace App\Console\Commands;

use App\Exceptions\PermissionAlreadyExistsException;
use Exception;
use Illuminate\Console\Command;

class CreatePermission extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:create {name} {slug} {description}';


    protected $description = 'Create a new system permission on permissions table';


    public function __construct()
    {
        parent::__construct();
    }


    public function handle()
    {
        try {
            $permissionModel = app(config('acl.models.permission'));

            try {
                $permission = $permissionModel->where('slug', $this->argument('slug'))
                    ->orWhere('name', $this->argument('name'))
                    ->first();
                if (!is_null($permission)) {
                    throw PermissionAlreadyExistsException::create();
                }
                $permissionModel->create([
                    'name' => $this->argument('name'),
                    'slug' => $this->argument('slug'),
                    'description' => $this->argument('description'),
                ]);
                $this->info('Permission created successfully!');
            } catch (Exception $exception) {
                $this->error('Permission was not created!');
            }
        } catch (Exception $exception) {
            $this->error($exception->getMessage());
        }
    }
}
