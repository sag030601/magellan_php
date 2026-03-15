<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnInRecordOfSeaServicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('record_of_sea_services', function (Blueprint $table) {
            $table->renameColumn('grt_dwt', 'grt');
            $table->string('dwt')->after('vessel_type');
            $table->string('period')->after('sign_off_date');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('record_of_sea_services', function (Blueprint $table) {
            $table->renameColumn('grt', 'grt_dwt');
            $table->dropColumn([
                'dwt',
                'period'
            ]);
        });
    }
}
