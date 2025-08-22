<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */

    public function up(): void
    {
        Schema::create('usuarios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('correo_electronico')->unique();
            $table->timestamp('correo_verificado_en')->nullable();
            $table->string('contrasena');
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nombre_guardia');
            $table->timestamps();
        });

        Schema::create('modelo_tiene_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('rol_id');
            $table->string('tipo_modelo');
            $table->unsignedBigInteger('modelo_id');
            $table->index(['modelo_id', 'tipo_modelo'], 'modelo_tiene_roles_modelo_id_tipo_modelo_indice');
            $table->foreign('rol_id')->references('id')->on('roles')->onDelete('cascade');
            $table->primary(['rol_id', 'modelo_id', 'tipo_modelo']);
        });

        Schema::create('permisos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('nombre_guardia');
            $table->timestamps();
        });

        Schema::create('rol_tiene_permisos', function (Blueprint $table) {
            $table->unsignedBigInteger('permiso_id');
            $table->unsignedBigInteger('rol_id');
            $table->foreign('permiso_id')->references('id')->on('permisos')->onDelete('cascade');
            $table->foreign('rol_id')->references('id')->on('roles')->onDelete('cascade');
            $table->primary(['permiso_id', 'rol_id']);
        });

        Schema::create('servicios', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->string('Foto');
            $table->timestamps();
        });

        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->decimal('precio', 10, 2);
            $table->integer('inventario')->default(0);
            $table->timestamps();
        });

        Schema::create('ordenes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->decimal('total', 10, 2);
            $table->enum('estado', ['pendiente', 'pagado', 'cancelado'])->default('pendiente');
            $table->timestamps();
        });

        Schema::create('items_orden', function (Blueprint $table) {
            $table->id();
            $table->foreignId('orden_id')->constrained('ordenes')->onDelete('cascade');
            $table->foreignId('producto_id')->nullable()->constrained('productos')->onDelete('set null');
            $table->foreignId('servicio_id')->nullable()->constrained('servicios')->onDelete('set null');
            $table->integer('cantidad')->default(1);
            $table->decimal('precio', 10, 2);
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items_orden');
        Schema::dropIfExists('ordenes');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('servicios');
        Schema::dropIfExists('rol_tiene_permisos');
        Schema::dropIfExists('permisos');
        Schema::dropIfExists('modelo_tiene_roles');
        Schema::dropIfExists('roles');
        Schema::dropIfExists('usuarios');
    }
};
