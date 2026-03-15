<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Schema\Grammars\RenameColumn;
use Illuminate\Support\Facades\Schema;

class AddAddressColumnsToOwners extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->renameColumn('address', 'registered_ship_owner_address');
        });

        // Step 2: Add new columns in a second schema block
        Schema::table('owners', function (Blueprint $table) {
            $table->string('ship_owner_representative_address')->nullable()->after('registered_ship_owner_address');
            $table->string('principle_address')->nullable()->after('ship_owner_representative_address');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('owners', function (Blueprint $table) {
            $table->renameColumn('registered_ship_owner_address', 'address');
            $table->dropColumn(['ship_owner_representative_address', 'principle_address']);
        });
    }
}
