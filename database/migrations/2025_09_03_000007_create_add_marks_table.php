<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAddMarksTable extends Migration
{
    public function up()
    {
        Schema::create('add_marks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('english_typing_speed')->nullable();
            $table->string('hindi_typing_speed')->nullable();
            $table->string('typing_accuracy')->nullable();
            $table->string('english_short_hand_speed')->nullable();
            $table->string('hindi_short_hand_speed')->nullable();
            $table->string('shorthand_accuracy')->nullable();
            $table->date('session_from')->nullable();
            $table->date('session_to')->nullable();
            $table->date('exam_date')->nullable();
            $table->date('issue_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }
}
