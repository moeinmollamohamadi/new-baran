<?php

namespace Kavoshgaran\Timeliner;

class Timeline
{
    public function __construct(public int $start, public int $end, public int $seconds, public array $data)
    {
    }

    public function length(): int
    {
        return (int)floor(($this->end - $this->start) / $this->seconds) + 1;
    }
}