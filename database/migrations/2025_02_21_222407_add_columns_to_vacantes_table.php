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
        Schema::table('vacantes', function (Blueprint $table) {
            //
            $table->string('titulo');
            $table->foreignId('salario_id')->constrained()->onDelete('cascade');
            $table->foreignId('categoria_id')->constrained()->onDelete('cascade');
            $table->string('empresa');
            $table->date('ultimo_dia');
            $table->text('descripcion');
            $table->string('imagen');
            $table->integer('publicado')->default(1);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vacantes', function (Blueprint $table) {
            //Debido a que en esta migración se crean claves foráneas, es necesario que en la función down se eliminen no solo las columnas, sino también las claves foráneas, garantizando así que el rollback se ejecute correctamente.
            $table->dropforeign('vacantes_categoria_id_foreign');
            $table->dropforeign('vacantes_salario_id_foreign');
            $table->dropforeign('vacantes_user_id_foreign');

            $table->dropColumn(['titulo','salario_id','categoria_id', 'empresa','ultimo_dia','descripcion','imagen','publicado','user_id',]);

            //Se puede hacer en modo arreglo como esta en el comando anterior o de la siguiente manera (columna por columna)
            // $table->dropcolumn('titulo');
            // $table->dropcolumn('salario_id');
            // $table->dropcolumn('categoria_id');
            // $table->dropcolumn('empresa');
            // $table->dropcolumn('ultimo_dia');
            // $table->dropcolumn('descripcion');
            // $table->dropcolumn('imagen');
            // $table->dropcolumn('publicado');
            // $table->dropcolumn('user_id');
        });
    }
};
