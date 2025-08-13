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
        Schema::create('TablePDF', function (Blueprint $table) {
            $table->id();
            $table->string('img');
            $table->string('table_title1');
            $table->string('table_title2');
            $table->string('specification');
            $table->string('table_title3');
            $table->string('description');
            $table->string('footer');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('TableOne');
    }
};
