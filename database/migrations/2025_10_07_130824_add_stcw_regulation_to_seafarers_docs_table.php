<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStcwRegulationToSeafarersDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->string('stcw_regulation')->nullable();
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
                'stcw_regulation',
            ]);
        });
    }
}
