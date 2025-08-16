<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('isbn')->nullable();
            $table->string('title');
            $table->unsignedBigInteger('publisher_id');
            $table->string('edition')->nullable();
            $table->year('publication_year')->nullable();
            $table->unsignedBigInteger('category_id');
            $table->integer('total_copies')->default(0);
            $table->string('location')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0=disponible,1=prestado,2=reservado,3=mantenimiento');
            $table->timestamps();

            // Llaves foráneas
            $table->foreign('publisher_id')->references('id')->on('publishers')->onDelete('restrict');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
