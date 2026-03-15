<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSignonDocumentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('signon_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signon_id')->nullable()->constrained('postsignon_docs');
            $table->string('file_path')->nullable();
            $table->integer('document_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('signon_documents');
    }
}
