<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('students', 'voters');
        Schema::table('voters', function (Blueprint $table) {
            $table->renameColumn('nisn', 'identity_number');
            $table->renameColumn('class', 'group');
            $table->string('voter_type', 20)->default('student')->after('id');
        });
    }

    public function down(): void
    {
        Schema::table('voters', function (Blueprint $table) {
            $table->dropColumn('voter_type');
            $table->renameColumn('identity_number', 'nisn');
            $table->renameColumn('group', 'class');
        });
        Schema::rename('voters', 'students');
    }
};
