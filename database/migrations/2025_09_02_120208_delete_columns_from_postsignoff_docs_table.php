<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DeleteColumnsFromPostsignoffDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignoff_docs', function (Blueprint $table) {
            $table->dropColumn([
                'document_id',
                'file_path'
            ]);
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
            $table->string('file_path')->nullable();
            $table->integer('document_id')->nullable();
        });
    }
}
