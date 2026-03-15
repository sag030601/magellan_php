<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVisaCountryColumnToSeafarersDocs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->string('visa_country')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->dropColumn([
                'visa_country',
            ]);
        });
    }
}
