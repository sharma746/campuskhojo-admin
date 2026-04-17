<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCollegeCourseTable extends Migration
{
    public function up()
    {
        Schema::create('college_course', function (Blueprint $table) {
            $table->id();
            $table->foreignId('college_id')->constrained('college')->onDelete('cascade');
            $table->string('course_name');
            $table->decimal('fees', 10, 2)->nullable();
            $table->string('duration')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('college_course');
    }
}
