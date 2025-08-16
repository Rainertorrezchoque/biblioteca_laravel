<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Loan extends Model
{
    use HasFactory;

    protected $table = 'loans'; // Nombre de la tabla real

    protected $fillable = [
        'user_id',
        'copy_id',
        'loan_date',
        'expected_return_date',
        'actual_return_date',
        'status',
        'fine_amount',
    ];

    // Relación: un préstamo pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relación: un préstamo pertenece a una copia
    public function copy()
    {
        return $this->belongsTo(Copy::class);
    }
}
