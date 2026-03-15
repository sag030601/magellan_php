<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCertificateNumberColumnToSeafarersDocs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->string('certificate_number')->nullable()->after('document_type_id');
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
            $table->dropColumn('certificate_number');
        });
    }
}
