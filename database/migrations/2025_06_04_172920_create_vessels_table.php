<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVesselsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('vessels', function (Blueprint $table) {
            $table->id();
            $table->string('employer')->nullable();
            $table->string('ship_name')->nullable();
            $table->string('imo_number')->nullable();
            $table->string('official_number')->nullable();
            $table->string('call_sign')->nullable();
            $table->string('gross_tonnage')->nullable();
            $table->string('kilo_watt')->nullable();
            $table->string('ship_type')->nullable();
            $table->string('ship_flag')->nullable();
            $table->string('sea_document')->nullable();
            $table->boolean('is_cba')->nullable()->default(false);
            $table->string('cba_document')->nullable();
            $table->string('policy_number')->nullable();
            $table->date('policy_validity')->nullable();
            $table->string('policy_document')->nullable();
            $table->string('mlc_certificate_number')->nullable();
            $table->date('mlc_issue_date')->nullable();
            $table->string('mlc_certificate')->nullable();
            $table->string('financial_security_document_number')->nullable();
            $table->string('financial_security_document')->nullable();
            $table->date('financial_security_document_validity')->nullable();
            $table->string('dmlc_part_1')->nullable();
            $table->string('dmlc_part_2')->nullable();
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
        Schema::dropIfExists('vessel');
    }
}
