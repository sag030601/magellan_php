<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNokDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('nok_docs', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->foreignId('candidate_id')->nullable()->constrained('candidate');
            $table->foreignId('relationship_id')->nullable()->constrained('nominee_relationship');
            $table->string('contact_number')->nullable();
            $table->string('address')->nullable();
            $table->string('emergency_contact')->nullable();
            $table->string('remark')->nullable();
            $table->string('beneficiary')->nullable();
            $table->date('dob')->nullable();
            $table->string('gender')->nullable();
            $table->string('file_path')->nullable();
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
        Schema::dropIfExists('nok_docs');
    }
}
