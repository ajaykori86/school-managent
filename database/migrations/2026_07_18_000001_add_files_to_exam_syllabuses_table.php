<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('exam_syllabuses', function (Blueprint $table) {
            $table->string('study_material_file')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('exam_syllabuses', function (Blueprint $table) {
            $table->dropColumn('study_material_file');
        });
    }
};
