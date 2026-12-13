<?php


namespace Kavoshgaran\Frostbite;

class EmpiricalFrostbitePossibility implements FrostbiteInterface
{
    protected ?int $possibility = null;

    public function __construct(?int $possibility)
    {
        $this->possibility = $possibility;
    }

    public function getPossibility(): ?int
    {
        return $this->possibility;
    }
}
