<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('required_skills');
            $table->foreignId('category_id')->nullable()->constrained('categories');
            $table->string('location');
            $table->enum('work_type', ['remote', 'on-site', 'hybrid']);
            $table->decimal('salary', 10, 2)->nullable();
            $table->date('application_deadline');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};