<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOwnersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('owners', function (Blueprint $table) {
            $table->id();
            $table->string('registered_ship_owner')->nullable();
            $table->string('ship_owner_representative')->nullable();
            $table->string('principle_name')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('contact_number')->nullable();
            $table->string('validity_type')->nullable();
            $table->date('validity_date')->nullable();
            $table->string('agreement_type')->nullable();
            $table->string('agreement')->nullable();
            $table->string('manager_chain_agreement')->nullable();
            $table->string('other_document')->nullable();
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
        Schema::dropIfExists('owner');
    }
}
