<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sections', function (Blueprint $table) {
            $table->string('strand', 50)->after('grade_level')->nullable();
        });

        Schema::table('subjects', function (Blueprint $table) {
            $table->string('strand', 50)->after('grade_level')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropColumn('strand');
        });

        Schema::table('sections', function (Blueprint $table) {
            $table->dropColumn('strand');
        });
    }
};
