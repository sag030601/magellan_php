<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateValueAddedCourseTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('value_added_courses', function (Blueprint $table) {
            $table->id();
            $table->integer('candidate_id')->nullable(); 
            $table->integer('country_id')->nullable();
            $table->integer('document_id')->nullable();
            $table->string('certificate_number')->nullable();
            $table->string('place_of_issue')->nullable();
            $table->string('file_upload')->nullable();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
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
        Schema::dropIfExists('value_added_course');
    }
}
