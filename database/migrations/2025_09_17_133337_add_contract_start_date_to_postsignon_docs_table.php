<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddContractStartDateToPostsignonDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignon_docs', function (Blueprint $table) {
            $table->integer('contract_start_date')->nullable()->after('sign_off_due');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('postsignon_docs', function (Blueprint $table) {
            $table->dropColumn('contract_start_date');
        });
    }
}
