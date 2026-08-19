<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['candidate', 'admin'])->default('candidate');
            $table->integer('age')->nullable();
            $table->string('job_title')->nullable();
            $table->text('bio')->nullable();
            $table->string('phone')->nullable();
            $table->string('skills')->nullable();
            $table->string('image')->nullable();
            $table->string('resume')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'age', 'job_title', 'bio', 'phone', 'skills', 'image', 'resume']);
        });
    }
};