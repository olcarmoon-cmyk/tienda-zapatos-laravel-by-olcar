<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetalleVenta extends Model
{
    use HasFactory;

    protected $table = 'DetalleVenta';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'IdVenta',
        'IdProducto',
        'Cantidad',
        'Precio',
        'SubTotal'
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'IdProducto');
    }

    public function venta()
    {
        return $this->belongsTo(Venta::class, 'IdVenta');
    }
}
