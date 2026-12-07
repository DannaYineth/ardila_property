<?php

namespace App\Contracts\AI;

use App\Services\AI\ExtractedPropertyData;

interface PropertyDescriptionExtractorInterface
{
    public function extract(string $description): ExtractedPropertyData;

    public function providerName(): string;

    public function modelName(): string;

    public function isSimulated(): bool;
}
