<?php

namespace App\Services\AI;

use App\Contracts\AI\PropertyDescriptionExtractorInterface;

/**
 * Deterministic NLP/regex extractor for development and testing when no external AI API key is configured.
 * Explicitly identifies itself as simulated (isSimulated() === true) and never invents missing fields.
 */
class SimulatedPropertyExtractor implements PropertyDescriptionExtractorInterface
{
    public function __construct(private readonly SchemaValidator $validator) {}

    public function extract(string $description): ExtractedPropertyData
    {
        $text = preg_replace('/\s+/', ' ', trim((new ListingEvidenceGuard)->listingText($description))) ?? '';

        $areaValue = null;
        $areaUnit = null;

        if (preg_match('/(\d{1,3}(?:,\d{3})+|\d{3,5}(?:\.\d+)?)\s*(?:sq\.?\s*ft\.?|sqft|sf|square\s+feet|pies\s+cuadrados)\b/i', $text, $m)) {
            $areaValue = (float) str_replace(',', '', $m[1]);
            $areaUnit = 'sqft';
        } elseif (preg_match('/(\d{2,4}(?:\.\d+)?)\s*(?:m2|m²|sqm|sq\.?\s*m\.?|metros\s+cuadrados)\b/i', $text, $m)) {
            $areaValue = (float) str_replace(',', '', $m[1]);
            $areaUnit = 'sqm';
        }

        $bedrooms = null;
        if (preg_match('/\b(\d{1,2})\s*(?:bed(?:room)?s?|br|bd|dormitorios?|habitaciones?)\b/i', $text, $m)) {
            $bedrooms = (int) $m[1];
        }

        $bathrooms = null;
        if (preg_match('/\b(\d{1,2}(?:[.,]\d+)?)\s*(?:bath(?:room)?s?|ba|baños?)\b/iu', $text, $m)) {
            $bathrooms = (float) str_replace(',', '.', $m[1]);
        }

        $garage = null;
        if (preg_match('/\b(no\s+garage|sin\s+garaje)\b/i', $text)) {
            $garage = 'Sin garaje';
        } elseif (preg_match('/\b(\d[\s-]*(?:car|stall)\s*(?:attached|detached|tuck-under|heated)?\s*garage|(?:attached|detached)\s*\d[\s-]*(?:car|stall)\s*garage|garaje\s+para\s+\d+\s*(?:vehículos|autos|carros))\b/i', $text, $m)) {
            $garage = trim($m[1]);
        } elseif (preg_match('/\b((?:attached|detached|heated|oversized)\s+garage|garaje\s+(?:cubierto|doble|privado))\b/i', $text, $m)) {
            $garage = trim($m[1]);
        }

        $condition = (new ListingEvidenceGuard)->generalCondition($text);

        return $this->validator->validate((new ListingEvidenceGuard)->constrain([
            'area_value' => $areaValue,
            'area_unit' => $areaUnit,
            'bedrooms' => $bedrooms,
            'bathrooms' => $bathrooms,
            'garage' => $garage,
            'property_condition' => $condition,
        ], $description), $this->providerName(), true);
    }

    public function providerName(): string
    {
        return 'simulated';
    }

    public function modelName(): string
    {
        return (string) config('ai.providers.simulated.model', 'ardila-regex-simulator-v1');
    }

    public function isSimulated(): bool
    {
        return true;
    }
}
