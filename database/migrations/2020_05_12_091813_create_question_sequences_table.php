<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionSequencesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('question_sequences', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('previous_question_id')->unsigned();
            $table->foreign('previous_question_id')->references('id')->on('questions')->onDelete('cascade');
            $table->foreignId('option_id')->constrained()->onDelete('cascade');
            $table->bigInteger('next_question_id');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('question_sequences');
    }
}
