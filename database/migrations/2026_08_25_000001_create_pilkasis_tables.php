<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', fn (Blueprint $t) => $t->boolean('is_admin')->default(false));
        Schema::create('students', function (Blueprint $t) {
            $t->id();
            $t->string('nisn', 20)->unique();
            $t->string('name');
            $t->string('class', 50);
            $t->timestamp('voted_at')->nullable();
            $t->timestamps();
        });
        Schema::create('candidates', function (Blueprint $t) {
            $t->id();
            $t->unsignedTinyInteger('number')->unique();
            $t->string('chairman_name');
            $t->string('vice_chairman_name');
            $t->string('photo')->nullable();
            $t->text('vision');
            $t->text('mission');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('votes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('candidate_id')->constrained()->restrictOnDelete();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votes');
        Schema::dropIfExists('candidates');
        Schema::dropIfExists('students');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn('is_admin'));
    }
};
