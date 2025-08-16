<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'isbn',
        'title',
        'publisher_id',
        'edition',
        'publication_year',
        'category_id',
        'total_copies',
        'location',
        'status',
    ];

    /**
     * Obtiene la editorial que publicó el libro.
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    /**
     * Obtiene la categoría a la que pertenece el libro.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Obtiene los préstamos asociados con el libro.
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function copies()
    {
        return $this->hasMany(Copy::class);
    }
}
