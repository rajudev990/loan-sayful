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
        Schema::create('loan_receives', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('group_id')->nullable();
            $table->bigInteger('member_id')->nullable();
            $table->bigInteger('loan_id')->nullable();
            $table->bigInteger('serial')->nullable();
            $table->date('date')->nullable();
            $table->float('amount')->nullable();
            $table->float('savings_amount')->nullable();
            $table->string('status')->default(1);
            $table->string('signature')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loan_receives');
    }
};
