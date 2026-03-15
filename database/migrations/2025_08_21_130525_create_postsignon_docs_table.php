<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePostsignonDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('postsignon_docs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->nullable()->constrained('candidate');
            $table->integer('country_id')->nullable();
            $table->integer('document_id')->nullable();
            $table->integer('issue_date')->nullable();
            $table->string('remark')->nullable();
            $table->string('sign_on_port')->nullable();
            $table->integer('sign_on_date')->nullable();
            $table->integer('sign_on_rank')->nullable();
            $table->integer('sign_off_due')->nullable();
            $table->string('imo_number')->nullable();
            $table->string('vessel_name')->nullable();
            $table->string('file_path')->nullable();
            $table->integer('created_at');
            $table->integer('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('postsignon_docs');
    }
}
