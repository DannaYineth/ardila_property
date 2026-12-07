<?php

namespace App\Providers;

use App\Contracts\AI\PropertyDescriptionExtractorInterface;
use App\Services\AI\GeminiPropertyExtractor;
use App\Services\AI\OpenAiPropertyExtractor;
use App\Services\AI\SchemaValidator;
use App\Services\AI\SimulatedPropertyExtractor;
use Illuminate\Support\ServiceProvider;

class AiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(SchemaValidator::class);

        $this->app->bind(PropertyDescriptionExtractorInterface::class, function ($app) {
            $provider = strtolower((string) config('ai.provider', 'simulated'));
            $validator = $app->make(SchemaValidator::class);

            return match ($provider) {
                'openai' => new OpenAiPropertyExtractor($validator),
                'gemini' => new GeminiPropertyExtractor($validator),
                default => new SimulatedPropertyExtractor($validator),
            };
        });
    }
}
