<?php

namespace App\Providers;

use App\Models\Blockchain;
use App\Services\HashService;
use App\Services\MiningService;
use App\Services\ValidationService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(HashService::class, fn () => new HashService());
        $this->app->singleton(MiningService::class, fn ($app) => new MiningService($app->make(HashService::class)));
        $this->app->singleton(ValidationService::class, fn ($app) => new ValidationService($app->make(HashService::class)));

        $this->app->singleton(Blockchain::class, function ($app) {
            return Cache::get('blockchain', function () use ($app) {
                $hashService = $app->make(HashService::class);
                $miningService = $app->make(MiningService::class);
                $validationService = $app->make(ValidationService::class);
                $blockchain = new Blockchain(
                    difficulty: 2,
                    hashService: $hashService,
                    miningService: $miningService,
                    validationService: $validationService
                );
                Cache::put('blockchain', $blockchain);
                return $blockchain;
            });
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
