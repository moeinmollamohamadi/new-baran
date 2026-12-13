<?php

namespace Kavoshgaran\BPMN;

class ProcessBaseEvent
{
    protected array $subscribers = [];

    /**
     * @param array $subscribers
     */
    public function __construct(public array $data = [])
    {
    }

    public function subscribe($class): void
    {
        $this->subscribers[] = $class;
    }

    public function fire(): void
    {
        //todo log

        foreach ($this->subscribers as $subscriber) {
            // todo
        }
    }
}