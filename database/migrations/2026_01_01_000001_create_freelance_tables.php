<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
        });

        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80)->unique();
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->text('description');
            $table->unsignedInteger('budget');
            $table->date('deadline');
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });

        Schema::create('order_skill', function (Blueprint $table) {
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->primary(['order_id', 'skill_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_skill');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('skills');
        Schema::dropIfExists('categories');
    }
};
