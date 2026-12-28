<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('foto_tempat', function (Blueprint $table) {
            $table->string('kredit', 150)->nullable()->after('jenis');
        });
    }

    public function down(): void
    {
        Schema::table('foto_tempat', function (Blueprint $table) {
            $table->dropColumn('kredit');
        });
    }
};
