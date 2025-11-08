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
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            
            $table->bigInteger('serial')->nullable();
            $table->string('name')->nullable();
            $table->string('image')->nullable();
            $table->string('phone')->nullable();
            $table->string('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('address')->nullable();
            $table->string('national_id')->nullable();


            $table->string('f_name')->nullable();
            $table->string('f_image')->nullable();
            $table->string('f_phone')->nullable();
            $table->string('f_dob')->nullable();
            $table->string('f_gender')->nullable();
            $table->string('f_address')->nullable();
            $table->string('f_national_id')->nullable();


            $table->string('m_name')->nullable();
            $table->string('m_image')->nullable();
            $table->string('m_phone')->nullable();
            $table->string('m_dob')->nullable();
            $table->string('m_gender')->nullable();
            $table->string('m_address')->nullable();
            $table->string('m_national_id')->nullable();


             $table->string('file_1')->nullable();
             $table->string('file_2')->nullable();
             $table->string('file_3')->nullable();
             $table->string('file_4')->nullable();




            $table->string('status')->default(1);
            $table->string('joined_at')->nullable();
            $table->string('created')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
