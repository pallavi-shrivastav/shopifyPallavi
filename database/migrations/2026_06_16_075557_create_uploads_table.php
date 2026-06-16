<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('uploads', function (Blueprint $table) {

            $table->id();

            $table->string('file_name');

            $table->integer('total_products')
                  ->default(0);

            $table->integer('processed_products')
                  ->default(0);

            $table->integer('success_products')
                  ->default(0);

            $table->integer('failed_products')
                  ->default(0);

            $table->string('status')
                  ->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('uploads');
    }
};