<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddCoursesTable extends Migration
{
    public function up()
    {
        Schema::create('add_courses', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('course_name');
            $table->longText('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
