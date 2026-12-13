<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Convierte una dirección tal como se copia de Zillow (u otra página) en una
 * "clave" comparable, para detectar propiedades repetidas aunque cambie el formato.
 *
 *   "1068 Chatsworth St N, Saint Paul, MN 55103"
 *   "1068 CHATSWORTH STREET NORTH, St. Paul, MN"      -> "1068 chatsworth st n"
 *
 * Solo se compara la línea de calle (lo que va antes de la primera coma), más el
 * apartamento/unidad si lo trae. La ciudad, el estado y el código postal se ignoran.
 */
final class AddressNormalizer
{
    /** Palabras que se unifican para que "Street" y "St" den la misma clave. */
    private const TOKEN_MAP = [
        // tipos de vía
        'street' => 'st', 'saint' => 'st', 'avenue' => 'ave', 'av' => 'ave', 'road' => 'rd',
        'boulevard' => 'blvd', 'drive' => 'dr', 'lane' => 'ln', 'court' => 'ct', 'place' => 'pl',
        'terrace' => 'ter', 'parkway' => 'pkwy', 'circle' => 'cir', 'highway' => 'hwy',
        'trail' => 'trl', 'square' => 'sq',
        // puntos cardinales
        'north' => 'n', 'south' => 's', 'east' => 'e', 'west' => 'w',
        'northeast' => 'ne', 'northwest' => 'nw', 'southeast' => 'se', 'southwest' => 'sw',
        // apartamento / unidad / suite
        'apartment' => 'unit', 'apt' => 'unit', 'suite' => 'unit', 'ste' => 'unit',
    ];

    /** Clave normalizada para comparar direcciones. Cadena vacía si no hay nada útil. */
    public static function key(?string $address): string
    {
        $street = self::streetLine((string) $address);
        $street = mb_strtolower(Str::ascii($street));
        $street = str_replace('#', ' unit ', $street);
        $street = preg_replace('/[^a-z0-9]+/', ' ', $street) ?? '';

        $tokens = preg_split('/\s+/', trim($street), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $tokens = array_map(static fn (string $token): string => self::TOKEN_MAP[$token] ?? $token, $tokens);

        return mb_substr(implode(' ', $tokens), 0, 255);
    }

    /** Dirección tal como se guarda: sin espacios sobrantes ni saltos de línea. */
    public static function clean(?string $address): string
    {
        return trim(preg_replace('/\s+/u', ' ', (string) $address) ?? '');
    }

    private static function streetLine(string $address): string
    {
        $address = self::clean($address);

        if ($address === '') {
            return '';
        }

        if (str_contains($address, ',')) {
            $parts = array_map('trim', explode(',', $address));
            $street = $parts[0];

            // Zillow a veces separa la unidad: "123 Main St, Apt 4, Saint Paul, MN 55103"
            if (isset($parts[1]) && preg_match('/^(?:apt|apartment|unit|suite|ste|#)\.?\s*#?\s*[\w-]+$/i', $parts[1]) === 1) {
                $street .= ' '.$parts[1];
            }

            return $street;
        }

        // Sin comas: se quita "MN 55103" (o solo el código postal) del final.
        $address = preg_replace('/\s+(?:mn|minnesota)(?:\s+\d{5}(?:-\d{4})?)?$/i', '', $address) ?? $address;

        return preg_replace('/\s+\d{5}(?:-\d{4})?$/', '', $address) ?? $address;
    }
}
