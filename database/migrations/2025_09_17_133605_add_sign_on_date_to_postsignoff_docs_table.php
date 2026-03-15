<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignOnDateToPostsignoffDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignoff_docs', function (Blueprint $table) {
            $table->integer('sign_on_date')->nullable()->after('sign_off_reason');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('postsignoff_docs', function (Blueprint $table) {
            $table->dropColumn('sign_on_date');
        });
    }
}
