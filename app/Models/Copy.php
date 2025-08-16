<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Copy extends Model
{
    use HasFactory;

    protected $table = 'copies'; // Nombre de la tabla real

    protected $fillable = [
        'book_id',
        'internal_code',
        'status',
    ];

    // Relación: una copia pertenece a un libro
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    // Relación: una copia puede tener muchos préstamos
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
