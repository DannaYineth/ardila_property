<?php

namespace App\Models;

use Database\Factories\PropertyImageFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyImage extends Model
{
    /** @use HasFactory<PropertyImageFactory> */
    use HasFactory;

    protected $fillable = [
        'path', 'alt_text', 'source', 'is_illustrative', 'is_cover', 'sort_order',
        'width', 'height', 'size_bytes', 'uploaded_by', 'rights_confirmed_at',
    ];

    protected $hidden = ['path'];

    protected function casts(): array
    {
        return [
            'is_illustrative' => 'boolean', 'is_cover' => 'boolean', 'sort_order' => 'integer',
            'width' => 'integer', 'height' => 'integer', 'size_bytes' => 'integer',
            'rights_confirmed_at' => 'datetime',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
