<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddStudentsTable extends Migration
{
    public function up()
    {
        Schema::create('add_students', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('full_name');
            $table->string('father_name');
            $table->string('husband_name')->nullable();
            $table->string('mother_name');
            $table->string('gender');
            $table->date('dob');
            $table->string('contact_number');
            $table->string('email');
            $table->string('caste');
            $table->string('religion')->nullable();
            $table->string('state');
            $table->string('district')->nullable();
            $table->string('pincode');
            $table->longText('full_address')->nullable();
            $table->string('eight')->nullable();
            $table->date('year_of_passing')->nullable();
            $table->string('board')->nullable();
            $table->string('roll_no')->nullable();
            $table->string('subject')->nullable();
            $table->string('mark')->nullable();
            $table->string('ten')->nullable();
            $table->string('ten_year_of_passing')->nullable();
            $table->string('ten_board')->nullable();
            $table->string('ten_roll_number')->nullable();
            $table->string('ten_roll_no')->nullable();
            $table->string('ten_subject')->nullable();
            $table->string('ten_mark')->nullable();
            $table->string('twelth')->nullable();
            $table->string('twelve_year_of_passing')->nullable();
            $table->string('twelve_board')->nullable();
            $table->string('twelve_roll_no')->nullable();
            $table->string('twelve_subject')->nullable();
            $table->string('twelve_mark')->nullable();
            $table->string('graduate_diploma')->nullable();
            $table->string('graduate_passing_of_year')->nullable();
            $table->string('graduate_board')->nullable();
            $table->string('graduate_roll_no')->nullable();
            $table->string('graduate_subject')->nullable();
            $table->string('graduate_mark')->nullable();
            $table->string('enrollment_number')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
