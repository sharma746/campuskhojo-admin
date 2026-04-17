<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('review', function (Blueprint $table) {
            $table->id();
            $table->string('student_name');
            $table->string('student_email')->nullable();
            $table->string('student_phone', 20)->nullable();
            $table->unsignedTinyInteger('rating');
            $table->text('review');
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('coaching_id')->nullable();
            $table->unsignedBigInteger('college_id')->nullable();
            $table->unsignedBigInteger('school_id')->nullable();
            $table->timestamps();

            $table->foreign('coaching_id')->references('id')->on('coaching')->nullOnDelete();
            $table->foreign('college_id')->references('id')->on('college')->nullOnDelete();
            $table->foreign('school_id')->references('id')->on('school')->nullOnDelete();
        });
    }

    public function down()
    {
        Schema::dropIfExists('review');
    }
};
