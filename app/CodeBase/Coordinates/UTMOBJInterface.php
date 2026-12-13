<?php


namespace App\CodeBase\Coordinates;


interface UTMOBJInterface
{
    public function getX(): float;

    public function getY(): float;

    public function getZone(): string;

    public function getZoneLetter(): string;

    public function getZoneNumber(): int;

    public function isValidated(): bool;
}
