<?php

namespace App\Services\Property;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class WebpImageSanitizer
{
    /** @return array{bytes: string, width: int, height: int} */
    public function sanitize(UploadedFile $file): array
    {
        $bytes = file_get_contents($file->getRealPath());
        if ($bytes === false || strlen($bytes) > 2097152 || strlen($bytes) < 20
            || substr($bytes, 0, 4) !== 'RIFF' || substr($bytes, 8, 4) !== 'WEBP'
            || unpack('V', substr($bytes, 4, 4))[1] !== strlen($bytes) - 8
            || $file->getMimeType() !== 'image/webp') {
            $this->reject();
        }

        $chunks = '';
        $imageChunks = 0;
        $hasExtendedHeader = false;
        $hasAlpha = false;
        $canvasDimensions = null;
        $frameDimensions = null;
        $imageType = null;
        $extendedAlpha = false;
        $offset = 12;
        while ($offset < strlen($bytes)) {
            if ($offset + 8 > strlen($bytes)) {
                $this->reject();
            }
            $type = substr($bytes, $offset, 4);
            $length = unpack('V', substr($bytes, $offset + 4, 4))[1];
            if ($length > strlen($bytes) - $offset - 8 || $offset + 8 + $length + ($length % 2) > strlen($bytes)) {
                $this->reject();
            }
            $payload = substr($bytes, $offset + 8, $length);
            if (! in_array($type, ['VP8X', 'VP8 ', 'VP8L', 'ALPH', 'ICCP', 'EXIF', 'XMP '], true)) {
                $this->reject();
            }
            if ($type === 'VP8X') {
                if ($offset !== 12 || $length !== 10 || (ord($payload[0]) & 0xC3) !== 0
                    || substr($payload, 1, 3) !== "\0\0\0") {
                    $this->reject();
                }
                $hasExtendedHeader = true;
                $extendedAlpha = (ord($payload[0]) & 0x10) !== 0;
                $canvasDimensions = [
                    unpack('V', substr($payload, 4, 3)."\0")[1] + 1,
                    unpack('V', substr($payload, 7, 3)."\0")[1] + 1,
                ];
                $payload[0] = chr(ord($payload[0]) & ~0x2C);
            }
            if ($type === 'ALPH') {
                if (! $hasExtendedHeader || $hasAlpha || $imageChunks > 0 || $length < 1) {
                    $this->reject();
                }
                $hasAlpha = true;
            }
            if ($type === 'VP8 ' || $type === 'VP8L') {
                $imageChunks++;
                if ($imageChunks !== 1 || ($type === 'VP8L' && ($hasAlpha || $length < 6 || $payload[0] !== "\x2f"))
                    || ($type === 'VP8 ' && ($length < 11 || substr($payload, 3, 3) !== "\x9d\x01\x2a" || (ord($payload[0]) & 1) !== 0))) {
                    $this->reject();
                }
                $imageType = $type;
                if ($type === 'VP8 ') {
                    $partitionLength = unpack('V', substr($payload, 0, 3)."\0")[1] >> 5;
                    if ($partitionLength < 1 || $partitionLength > $length - 10 || (ord($payload[0]) & 0x10) === 0) {
                        $this->reject();
                    }
                    $frameDimensions = [unpack('v', substr($payload, 6, 2))[1] & 0x3FFF, unpack('v', substr($payload, 8, 2))[1] & 0x3FFF];
                } else {
                    $header = unpack('V', substr($payload, 1, 4))[1];
                    if (($header >> 29) !== 0) {
                        $this->reject();
                    }
                    $frameDimensions = [($header & 0x3FFF) + 1, (($header >> 14) & 0x3FFF) + 1];
                }
            }
            if (in_array($type, ['VP8X', 'VP8 ', 'VP8L', 'ALPH'], true)) {
                $chunks .= $type.pack('V', $length).$payload.($length % 2 ? "\0" : '');
            }
            $offset += 8 + $length + ($length % 2);
        }
        if ($imageChunks !== 1 || ($canvasDimensions !== null && $canvasDimensions !== $frameDimensions)
            || ($imageType === 'VP8 ' && $extendedAlpha !== $hasAlpha)) {
            $this->reject();
        }

        $sanitized = 'RIFF'.pack('V', strlen($chunks) + 4).'WEBP'.$chunks;
        $dimensions = @getimagesizefromstring($sanitized);
        if ($dimensions === false || ($dimensions['mime'] ?? '') !== 'image/webp'
            || $dimensions[0] < 1 || $dimensions[1] < 1 || $dimensions[0] > 2000 || $dimensions[1] > 2000
            || $dimensions[0] * $dimensions[1] > 4000000) {
            $this->reject();
        }

        return ['bytes' => $sanitized, 'width' => $dimensions[0], 'height' => $dimensions[1]];
    }

    private function reject(): never
    {
        throw ValidationException::withMessages([
            'images' => __('Usa imágenes WebP estáticas válidas de hasta 2 MiB y 2000 × 2000 píxeles. Activa JavaScript para prepararlas antes de subirlas.'),
        ]);
    }
}
