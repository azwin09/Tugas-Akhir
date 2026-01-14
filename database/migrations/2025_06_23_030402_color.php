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
       Schema::Create('colors', function (Blueprint $table) {
            // Ubah presisi decimal menjadi lebih besar
            $table->id();
            $table->bigInteger('category_id')->unsigned()->nullable();
            $table->string('name', 30)->nullable();
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::dropIfExists('colors');
    }
};
