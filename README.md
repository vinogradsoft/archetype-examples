# Archetype in action

A weather station reports **12 °C**. You correct the reading to **15 °C** in PHP. When does SQLite see the change?

This is the runnable example from the [Archetype](https://github.com/vinogradsoft/archetype) tutorial. Each run creates one table in memory and inserts a sample reading. You can run it offline once the dependencies are installed.

## Run it

You'll need PHP 8.4+ with DOM, cURL, Tokenizer and PDO SQLite, and Composer 2.2+.

```sh
git clone https://github.com/vinogradsoft/archetype-examples.git
cd archetype-examples
composer install
composer demo
```

The first number is the original reading. The second comes from a fresh database query.

```text
12
15
```

In [run.php](run.php), `WeatherRegistry::create()` and `MapperRegistry` share one `SessionContext`. The first read records the station's original values in that context. When you call `flush()`, the unit of work compares the edited station with that snapshot and saves the change.

## Try it without `flush()`

Open [run.php](run.php) and comment out just the `$work->flush();` line. Keep `$work->clearManagedState();` and run `composer demo` again.

This time you get `12` twice. The assignment changed the PHP object, but the database still holds the original reading. Restore `flush()` to save the edit.

Why clear the managed state? Both reads execute SQL. If the station is still in the Identity Map, the mapper returns the same PHP object with its local edits. Clearing the map lets you see the value stored in SQLite.

## Follow the SQL

1. [Observations.php](src/Weather/Observations.php) defines the two operations. The interface gives `readStation()` a [Station](src/Weather/Station.php) return type.
2. [weather.xml](mappers/weather.xml) maps `degrees_c` to `$station->temperature`. Its `update="changeTemperature"` attribute points to the SQL that saves a changed station.
3. `composer demo` generates the mapper before running the script. Open `var/generated/App/Weather/WeatherDataAccess.php` and search for `UPDATE weather_stations` to see the generated PHP.

Composer installs Archetype from GitHub at the revision recorded in [composer.lock](composer.lock). You only need this checkout.

[English walkthrough](https://github.com/vinogradsoft/archetype/blob/main/docs/en/getting-started.md) · [Руководство на русском](https://github.com/vinogradsoft/archetype/blob/main/docs/ru/tutorials/getting-started.md) · [BSD 3-Clause](LICENSE)
