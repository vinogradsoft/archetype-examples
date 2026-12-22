<?php
declare(strict_types=1);

use App\Weather\Station;
use App\Weather\WeatherRegistry;
use Archetype\Database\AbstractPdoDatabaseAccess;
use Archetype\Database\ClientRegistry;
use Archetype\Database\PdoClient;
use Archetype\Mapper\MapperRegistry;
use Archetype\Mapper\SessionContext;
use Archetype\Mapper\UnitOfWork;

require __DIR__ . '/vendor/autoload.php';

$db = new PdoClient(new class([]) extends AbstractPdoDatabaseAccess {
    public function getDsn(): string
    {
        return 'sqlite::memory:';
    }
});
$db->update('CREATE TABLE weather_stations (station_key TEXT PRIMARY KEY, degrees_c INTEGER NOT NULL)');
$db->update("INSERT INTO weather_stations VALUES ('MSK-01', 12)");

$clients = new ClientRegistry();
$clients->register('default', static fn() => $db);
$context = new SessionContext();
$weather = WeatherRegistry::create($clients, $context);
$mappers = new MapperRegistry([Station::class => $weather], $context);
$work = new UnitOfWork($mappers, $db->getTransactionManager());

$station = $weather->readStation('MSK-01');
echo $station->temperature, PHP_EOL;
$station->temperature = 15;
$work->flush();
$work->clearManagedState();

echo $weather->readStation('MSK-01')->temperature, PHP_EOL;
