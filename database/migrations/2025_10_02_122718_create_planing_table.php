<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlaningTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('planings', function (Blueprint $table) {
            $table->id();
            $table->foreign('candidate_id')->references('id')->on('candidate'); 
            $table->string('rank')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('contract_duration')->nullable();
            $table->date('tentative_travel_date')->nullable();
            $table->date('tentative_joining_schedule')->nullable();
            $table->string('wages')->nullable();
            $table->integer('added_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('planings');
    }
}
