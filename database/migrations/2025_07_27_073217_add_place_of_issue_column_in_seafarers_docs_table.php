<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPlaceOfIssueColumnInSeafarersDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->string('place_of_issue')->nullable()->after('certificate_number');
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
            $table->dropColumn('place_of_issue');
        });
    }
}
