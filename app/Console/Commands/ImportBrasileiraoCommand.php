<?php

namespace App\Console\Commands;

use App\Services\BrasileiraoImporter;
use Illuminate\Console\Command;

class ImportBrasileiraoCommand extends Command
{
    protected $signature = 'catalog:import-brasileirao {--path= : Caminho do JSON}';

    protected $description = 'Importa as camisas do Brasileirão para o catálogo';

    public function handle(BrasileiraoImporter $importer): int
    {
        $path = $this->option('path') ?: database_path('data/brasileirao.json');

        if (! is_file($path)) {
            $this->error("Arquivo não encontrado: {$path}");

            return self::FAILURE;
        }

        $result = $importer->import($path);

        $this->info(sprintf(
            'Brasileirão: %d criados, %d atualizados, %d na coleção.',
            $result['created'],
            $result['updated'],
            $result['collection']
        ));

        return self::SUCCESS;
    }
}
