<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRelationshipFieldsToAddStudentsTable extends Migration
{
    public function up()
    {
        Schema::table('add_students', function (Blueprint $table) {
            $table->unsignedBigInteger('select_course_id')->nullable();
            $table->foreign('select_course_id', 'select_course_fk_10704609')->references('id')->on('add_courses');
            $table->unsignedBigInteger('created_by_id')->nullable();
            $table->foreign('created_by_id', 'created_by_fk_10704653')->references('id')->on('users');
        });
    }
}
