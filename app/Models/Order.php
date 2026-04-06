<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes; // Para el borrado lógico

class Order extends Model
{
    use SoftDeletes; // Habilita el archivado (borrado lógico)

    protected $fillable = [
        'invoice_number', 'status', 'process_name', 'evidence_path', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class); // Una orden pertenece a un usuario
    }
}