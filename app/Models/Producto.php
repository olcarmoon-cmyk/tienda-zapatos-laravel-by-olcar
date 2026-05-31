<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $table = 'Producto';

    protected $primaryKey = 'Id';

    public $timestamps = false;

    protected $fillable = [
        'Nombre',
        'Marca',
        'Talla',
        'Color',
        'Precio',
        'Stock',
        'Imagen',
        'IdCategoria'
    ];

    // Relación
    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'IdCategoria');
    }

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'IdProducto');
    }
}
