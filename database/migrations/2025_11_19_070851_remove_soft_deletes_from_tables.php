<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['pelanggaran', 'prestasi', 'sanksi', 'pelaksanaan_sanksi'] as $tabel) {
            if (Schema::hasColumn($tabel, 'deleted_at')) {
                Schema::table($tabel, function (Blueprint $table) {
                    $table->dropSoftDeletes();
                });
            }
        }
    }

    public function down(): void
    {
        Schema::table('pelanggaran', function (Blueprint $table) {
            $table->softDeletes();
        });
        
        Schema::table('prestasi', function (Blueprint $table) {
            $table->softDeletes();
        });
        
        Schema::table('sanksi', function (Blueprint $table) {
            $table->softDeletes();
        });
        
        Schema::table('pelaksanaan_sanksi', function (Blueprint $table) {
            $table->softDeletes();
        });
    }
};