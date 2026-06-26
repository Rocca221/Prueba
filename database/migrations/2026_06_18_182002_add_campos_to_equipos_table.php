<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->string('nombre')->after('id');
            $table->string('numero_serie')->after('nombre');
            $table->text('descripcion')->nullable()->after('numero_serie');
        });
    }

    public function down(): void
    {
        Schema::table('equipos', function (Blueprint $table) {
            $table->dropColumn(['nombre', 'numero_serie', 'descripcion']);
        });
    }
};