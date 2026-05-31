<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;

    protected $table = 'Venta';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'Fecha',
        'IdCliente',
        'IdUsuario',
        'Total'
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'IdCliente');
    }
    public function usuario()
    {
        return $this->belongsTo(User::class, 'IdUsuario');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'IdVenta');
    }
}
