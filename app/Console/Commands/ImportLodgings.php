<?php

namespace App\Console\Commands;

use App\Models\Lodging;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

/**
 * Loads the OpenStreetMap lodging snapshot (CSV, optionally gzipped) into the lodgings table.
 * The snapshot is made by scripts/osm_lodgings.py.
 */
class ImportLodgings extends Command
{
    protected $signature = 'lodgings:import {path=database/data/lodgings.csv.gz} {--if-empty : Skip when the table already has rows}';

    protected $description = 'Load the OpenStreetMap lodging directory snapshot';

    private const COLUMNS = ['ref', 'name', 'kind', 'place', 'lat', 'lon', 'address', 'phone', 'website', 'stars'];

    public function handle(): int
    {
        if ($this->option('if-empty') && Lodging::query()->exists()) {
            $this->info('Lodgings already loaded.');

            return self::SUCCESS;
        }

        $path = $this->argument('path');
        $path = is_file($path) ? $path : base_path($path);

        if (! is_file($path)) {
            $this->error("Snapshot not found: {$this->argument('path')}");

            return self::FAILURE;
        }

        $handle = str_ends_with($path, '.gz') ? gzopen($path, 'rb') : fopen($path, 'rb');

        if (fgetcsv($handle, escape: '') !== self::COLUMNS) {
            $this->error('Unexpected columns. Expected: ' . implode(',', self::COLUMNS));

            return self::FAILURE;
        }

        $loaded = $skipped = 0;

        DB::transaction(function () use ($handle, &$loaded, &$skipped) {
            Lodging::query()->delete();
            $batch = [];

            while (($line = fgetcsv($handle, escape: '')) !== false) {
                $row = count($line) === count(self::COLUMNS) ? $this->row(array_combine(self::COLUMNS, $line)) : null;

                if (! $row) {
                    $skipped++;

                    continue;
                }

                $batch[$row['ref']] = $row;

                if (count($batch) === 500) {
                    Lodging::insert(array_values($batch));
                    $loaded += count($batch);
                    $batch = [];
                }
            }

            if ($batch) {
                Lodging::insert(array_values($batch));
                $loaded += count($batch);
            }
        });

        fclose($handle);
        Cache::forget('lodgings.total');
        Cache::forget('lodgings.places');
        Cache::forget('lodgings.overview');
        $this->info("Loaded {$loaded} lodgings, skipped {$skipped} invalid rows.");

        return self::SUCCESS;
    }

    private function row(array $r): ?array
    {
        $r = array_map(fn ($v) => trim((string) $v), $r);
        $lat = filter_var($r['lat'], FILTER_VALIDATE_FLOAT);
        $lon = filter_var($r['lon'], FILTER_VALIDATE_FLOAT);

        if (! preg_match('~^(node|way|relation)/\d+$~', $r['ref']) || $r['name'] === '' || $r['place'] === ''
            || ! isset(Lodging::KINDS[$r['kind']]) || $lat === false || $lon === false
            || $lat < -11.5 || $lat > 6.5 || $lon < 94.5 || $lon > 141.5) {
            return null;
        }

        $stars = filter_var($r['stars'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 5]]);

        return [
            'ref' => $r['ref'],
            'name' => mb_substr($r['name'], 0, 255),
            'kind' => $r['kind'],
            'place' => mb_substr($r['place'], 0, 80),
            'place_key' => Lodging::placeKey(mb_substr($r['place'], 0, 80)),
            'lat' => round($lat, 6),
            'lon' => round($lon, 6),
            'address' => mb_substr($r['address'], 0, 255) ?: null,
            'phone' => mb_substr($r['phone'], 0, 60) ?: null,
            'website' => mb_substr($r['website'], 0, 255) ?: null,
            'stars' => $stars === false ? null : $stars,
        ];
    }
}
