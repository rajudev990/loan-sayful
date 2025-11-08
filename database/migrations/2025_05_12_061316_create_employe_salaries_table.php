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
        Schema::create('employe_salaries', function (Blueprint $table) {
            $table->id();
            $table->string('employe_id')->nullable();
            $table->string('date')->nullable();
            $table->float('amount')->nullable();
            $table->string('status')->default(1);
            $table->string('created')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employe_salaries');
    }
};
