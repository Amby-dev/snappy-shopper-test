<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\LazyCollection;

class ImportPostcodes extends Command
{
    private const int SRID = 4326;

    private const int SUBSET_DIVIDER = 2000;

    private const string FILENAME = 'ukpostcodes.csv';

    protected $signature = 'import:postcodes {--force} {--subset}';

    protected $description = 'import UK postcode data with lat/long coordinates';

    public function handle()
    {
        DB::disableQueryLog();

        $subset = $this->option('subset');
        $truncateExisting = $this->option('force');

        $startMessage = 'Starting Import.';

        if ($subset) {
            $startMessage .= ' Importing subset.';
        }

        if ($truncateExisting) {
            $startMessage .= ' Fresh start.';
            DB::table('postcodes')->truncate();
        }

        $this->line($startMessage);

        // Could move to a command argument
        // Decided not to as this would likely become a request to an external resource rather than storing the dataset
        $inputFile = database_path('data/' . self::FILENAME);

        $totalRows = max(0, count(file($inputFile, FILE_SKIP_EMPTY_LINES)) - 1)
            / ($subset ? self::SUBSET_DIVIDER : 1);

        $bar = $this->output->createProgressBar($totalRows);
        $bar->start();

        $now = now();
        $importCount = 0;
        LazyCollection::make(function () use ($inputFile) {
            $handle = fopen($inputFile, 'r');

            $headers = fgetcsv($handle);

            while (($row = fgetcsv($handle)) !== false) {
                yield array_combine($headers, $row);
            }

            fclose($handle);
        })
            ->when($subset, fn ($collection) => $collection->nth(self::SUBSET_DIVIDER))
            ->each(function (array $row) use ($now, $bar, &$importCount) {
                DB::table('postcodes')->updateOrInsert(
                    ['postcode' => $row['postcode']],
                    [
                        'location' => DB::raw(sprintf(
                            "ST_GeomFromText('POINT(%s %s)', " . self::SRID . ")",
                            (float)$row['longitude'],
                            (float)$row['latitude'],
                        )),
                        'updated_at' => $now,
                        'created_at' => $now,
                    ],
                );

                $importCount++;
                $bar->advance();
            });

        $bar->finish();
        $this->newLine();
        $this->info("Imported {$importCount} postcodes");
    }
}
