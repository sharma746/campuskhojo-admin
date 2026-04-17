<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadTable extends Migration
{
    public function up()
    {
        Schema::create('lead', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone', 20)->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('course_interest')->nullable();
            $table->string('source')->nullable();
            $table->string('status', 20)->default('new');
            $table->text('message')->nullable();
            $table->string('assigned_to')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('coaching_id')->nullable();
            $table->unsignedBigInteger('college_id')->nullable();
            $table->unsignedBigInteger('school_id')->nullable();
            $table->timestamps();

            $table->foreign('coaching_id')->references('id')->on('coaching')->onDelete('set null');
            $table->foreign('college_id')->references('id')->on('college')->onDelete('set null');
            $table->foreign('school_id')->references('id')->on('school')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('lead');
    }
}
