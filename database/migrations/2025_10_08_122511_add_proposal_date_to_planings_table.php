<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddProposalDateToPlaningsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('planings', function (Blueprint $table) {
            $table->string('upload_file')->nullable();
            $table->date('proposal_date')->nullable();
            $table->date('approval_date')->nullable();
            $table->string('proposal_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('planings', function (Blueprint $table) {
            $table->dropColumn([
                'upload_file',
                'proposal_date',
                'approval_date',
                'proposal_status'
            ]);
        });
    }
}
