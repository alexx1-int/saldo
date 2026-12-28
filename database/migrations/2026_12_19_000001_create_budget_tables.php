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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 50);
            $table->enum('type', ['income', 'expense']);
            $table->unsignedBigInteger('limit_minor')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'name']);
            $table->unique(['user_id', 'id']);
        });

        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id');
            $table->unsignedBigInteger('amount_minor');
            $table->date('date');
            $table->string('description')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'date']);
            $table->foreign(['user_id', 'category_id'])->references(['user_id', 'id'])->on('categories');
        });

        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->unsignedBigInteger('target_minor');
            $table->unsignedBigInteger('current_minor')->default(0);
            $table->timestamps();
        });

        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 30);
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::create('tag_transaction', function (Blueprint $table) {
            $table->foreignId('transaction_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained()->cascadeOnDelete();
            $table->primary(['transaction_id', 'tag_id']);
        });
    }

    public function down(): void
    {
        foreach (['tag_transaction', 'tags', 'goals', 'transactions', 'categories'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};
