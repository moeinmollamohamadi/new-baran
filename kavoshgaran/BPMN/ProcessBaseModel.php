<?php

namespace Kavoshgaran\BPMN;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

abstract class ProcessBaseModel extends Model
{
    public function getProcessName(): string
    {
        return static::class;
    }

    public function getProcessKey(): string
    {
        return $this->getProcessName() . ':' . $this->getKey();
    }

    public function getCurrentActivity(): string
    {
        // todo
    }

    public function startProcess(): void
    {
        // todo
    }

    public function process_events(): MorphToMany
    {
        return $this->morphToMany(ProcessEventHistory::class, 'processable');
    }

    public function process_activities(): MorphToMany
    {
        return $this->morphToMany(ProcessActivityHistory::class, 'processable');
    }
}