<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddArrivalDateToPostsignoffDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignoff_docs', function (Blueprint $table) {
            $table->integer('arrival_date')->nullable();
            $table->integer('contract_completion_date')->nullable();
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
            $table->dropColumn([
                'arrival_date',
                'contract_completion_date'
            ]);
        });
    }
}
