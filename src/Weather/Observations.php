<?php
declare(strict_types=1);

namespace App\Weather;

interface Observations
{
    public function readStation(string $code): Station;
    public function changeTemperature(Station $station): void;
}
