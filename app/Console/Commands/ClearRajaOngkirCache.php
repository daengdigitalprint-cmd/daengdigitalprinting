<?php

namespace App\Console\Commands;

use App\Services\RajaOngkirService;
use Illuminate\Console\Command;

class ClearRajaOngkirCache extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rajaongkir:clear-cache';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clear RajaOngkir cache (cities, provinces, and shipping costs)';

    /**
     * Execute the console command.
     */
    public function handle(RajaOngkirService $rajaOngkirService)
    {
        $this->info('Clearing RajaOngkir cache...');
        
        try {
            $rajaOngkirService->clearCache();
            $this->info('✅ RajaOngkir cache cleared successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('❌ Failed to clear cache: ' . $e->getMessage());
            return 1;
        }
    }
} 