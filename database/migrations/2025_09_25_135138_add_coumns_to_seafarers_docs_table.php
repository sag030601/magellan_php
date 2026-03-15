<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCoumnsToSeafarersDocsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->string('visa_category')->nullable();
            $table->string('visa_entry_type')->nullable();
            $table->integer('visa_arrive_date')->nullable();
            $table->string('border_number')->nullable();
            $table->string('remark')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seafarers_docs', function (Blueprint $table) {
            $table->dropColumn([
                'visa_category',
                'visa_entry_type',
                'visa_arrive_date',
                'border_number',
                'remark',
            ]);
        });
    }
}
