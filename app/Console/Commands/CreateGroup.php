<?php

namespace App\Console\Commands;

use App\Exceptions\GroupAlreadyExistsException;
use Exception;
use Illuminate\Console\Command;

class CreateGroup extends Command
{
    protected $signature = 'group:create {name} {slug} {description}';
    protected $description = 'Create a new group on groups table';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        try {
            $groupModel = app(config('acl.models.group'));
            try {
                $group = $groupModel->where('slug', $this->argument('slug'))
                    ->orWhere('name', $this->argument('name'))
                    ->first();

                if ($group) GroupAlreadyExistsException::create();

                $groupModel->create([
                    'name' => $this->argument('name'),
                    'slug' => $this->argument('slug'),
                    'description' => $this->argument('description'),
                ]);
                $this->info('Group created successfully!');
            } catch (Exception $exception) {
                $this->error('Group was not created!');
            }
        } catch (Exception $exception) {
            $this->error($exception->getMessage());
        }
    }
}
