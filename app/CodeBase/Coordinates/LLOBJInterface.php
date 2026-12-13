<?php


namespace App\CodeBase\Coordinates;


interface LLOBJInterface
{
    public function getLat(): float;

    public function getLong(): float;

    public function isValidated(): bool;
}
