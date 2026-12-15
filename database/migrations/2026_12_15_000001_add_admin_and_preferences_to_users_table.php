<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('es_admin')->default(false)->after('password');
            // {"pedido": {"database": true, "mail": false}, ...} — null = valores por defecto
            $table->json('preferencias')->nullable()->after('es_admin');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['es_admin', 'preferencias']);
        });
    }
};
