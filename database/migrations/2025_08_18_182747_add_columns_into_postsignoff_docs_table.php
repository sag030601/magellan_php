<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsIntoPostsignoffDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('postsignoff_docs', function(Blueprint $table){
            $table->dropColumn('expiry_date');
            $table->string('vessel_name')->nullable()->after('issue_date');
            $table->string('imo_number')->nullable()->after('issue_date');
            $table->string('sign_off_rank')->nullable()->after('issue_date');
            $table->integer('sign_off_date')->nullable()->after('issue_date');
            $table->string('sign_off_port')->nullable()->after('issue_date');
            $table->string('remark')->nullable()->after('issue_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('postsignoff_docs', function(Blueprint $table){
            $table->date('expiry_date')->nullable();
            $table->dropColumn([
                'vessel_name',
                'imo_number',
                'sign_off_rank',
                'sign_off_date',
                'sign_off_port',
                'remark'
            ]);
        });
    }
}
