<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('Categoria', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Nombre');
        });

        Schema::create('Cliente', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Nombre');
            $table->string('Telefono')->nullable();
            $table->string('Correo')->nullable();
        });

        Schema::create('Producto', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Nombre');
            $table->string('Marca')->nullable();
            $table->integer('Talla')->nullable();
            $table->string('Color')->nullable();
            $table->decimal('Precio', 10, 2);
            $table->integer('Stock')->default(0);
            $table->string('Imagen')->nullable();
            $table->unsignedInteger('IdCategoria');

            $table->foreign('IdCategoria')
                ->references('Id')
                ->on('Categoria')
                ->restrictOnDelete();
        });

        Schema::create('Venta', function (Blueprint $table) {
            $table->increments('Id');
            $table->dateTime('Fecha');
            $table->unsignedInteger('IdCliente');
            $table->unsignedBigInteger('IdUsuario');
            $table->decimal('Total', 10, 2);

            $table->foreign('IdCliente')
                ->references('Id')
                ->on('Cliente')
                ->restrictOnDelete();

            $table->foreign('IdUsuario')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });

        Schema::create('DetalleVenta', function (Blueprint $table) {
            $table->increments('Id');
            $table->unsignedInteger('IdVenta');
            $table->unsignedInteger('IdProducto');
            $table->integer('Cantidad');
            $table->decimal('Precio', 10, 2);
            $table->decimal('SubTotal', 10, 2);

            $table->foreign('IdVenta')
                ->references('Id')
                ->on('Venta')
                ->cascadeOnDelete();

            $table->foreign('IdProducto')
                ->references('Id')
                ->on('Producto')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('DetalleVenta');
        Schema::dropIfExists('Venta');
        Schema::dropIfExists('Producto');
        Schema::dropIfExists('Cliente');
        Schema::dropIfExists('Categoria');
    }
};
