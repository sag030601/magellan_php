<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddSignOfReasonColumnIntoPostsignoffDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignoff_docs', function (Blueprint $table) {
            $table->string('sign_off_reason')->nullable()->after('vessel_name');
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
            $table->dropColumn('sign_off_reason');
        });
    }
}
