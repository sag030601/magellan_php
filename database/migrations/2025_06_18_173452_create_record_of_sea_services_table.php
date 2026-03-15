<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecordOfSeaServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('record_of_sea_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('candidate_id');
            $table->foreign('candidate_id')->references('id')->on('candidate');;
            $table->string('rank')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('flag')->nullable();
            $table->string('vessel_type')->nullable();
            $table->string('grt_dwt')->nullable();
            $table->string('bhp')->nullable();
            $table->string('engine_type')->nullable();
            $table->date('sign_on_date')->nullable();
            $table->date('sign_off_date')->nullable();
            $table->string('reason_of_sign_off')->nullable();
            $table->string('owner_company')->nullable();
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
        Schema::dropIfExists('record_of_sea_services');
    }
}
