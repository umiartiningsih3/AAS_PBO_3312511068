<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('rekaps', function (Blueprint $table) {
            $table->foreignId('karyawan_id')->nullable()->after('periode')->constrained('karyawans')->onDelete('cascade');
            $table->foreignId('divisi_id')->nullable()->after('karyawan_id')->constrained('divisis', 'id_divisi')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('rekaps', function (Blueprint $table) {
            $table->dropForeign(['karyawan_id']);
            $table->dropForeign(['divisi_id']);
            $table->dropColumn(['karyawan_id', 'divisi_id']);
        });
    }
};
