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
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('serial')->nullable();
            $table->bigInteger('group_id')->nullable();
            $table->bigInteger('member_id')->nullable();
            $table->bigInteger('loan_limit_id')->nullable();
            $table->bigInteger('percentage_id')->nullable();
            $table->float('amount')->nullable();
            $table->string('loan_date')->nullable();
            $table->string('loan_day')->nullable();
            $table->string('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
