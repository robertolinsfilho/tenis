<?php

namespace App\Console\Commands;

use App\Services\CatalogLinker;
use Illuminate\Console\Command;

class LinkCatalogCommand extends Command
{
    protected $signature = 'catalog:link';

    protected $description = 'Associa produtos às coleções do menu e da home';

    public function handle(CatalogLinker $linker): int
    {
        $counts = $linker->linkAll();

        foreach ($counts as $handle => $count) {
            $this->line(sprintf('%s: %d produtos', $handle, $count));
        }

        $this->info('Coleções atualizadas.');

        return self::SUCCESS;
    }
}
