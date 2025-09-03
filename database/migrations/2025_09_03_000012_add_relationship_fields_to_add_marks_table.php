<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToAddMarksTable extends Migration
{
    public function up()
    {
        Schema::table('add_marks', function (Blueprint $table) {
            $table->unsignedBigInteger('select_enrollment_number_id')->nullable();
            $table->foreign('select_enrollment_number_id', 'select_enrollment_number_fk_10704672')->references('id')->on('add_students');
            $table->unsignedBigInteger('select_course_id')->nullable();
            $table->foreign('select_course_id', 'select_course_fk_10704673')->references('id')->on('add_courses');
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->foreign('created_by_id', 'created_by_fk_10704687')->references('id')->on('users');
        });
    }
}
