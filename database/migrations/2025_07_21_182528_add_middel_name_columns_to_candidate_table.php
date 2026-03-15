<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMiddelNameColumnsToCandidateTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('candidate', function (Blueprint $table) {
            $table->string('middle_name')->nullable()->after('given_name');
            $table->string('gender')->nullable()->after('nationality_id');
            $table->string('religion')->nullable()->after('rank_id');
            $table->string('marital_status')->nullable();
            $table->string('license')->nullable();
            $table->date('passport_issue_date')->nullable()->after('passport_number');
            $table->date('passport_expiry_date')->nullable()->after('passport_number');
            $table->string('cdc_number')->nullable();
            $table->date('cdc_issue_date')->nullable();
            $table->date('cdc_expiry_date')->nullable();
            $table->string('photo_upload')->nullable();
            $table->string('international_airport')->nullable()->after('residence_address');
            $table->string('domestic_airport')->nullable()->after('residence_address');
            $table->string('building_name')->nullable()->after('residence_address');
            $table->string('house_no')->nullable()->after('residence_address');
            $table->string('province')->nullable()->after('residence_address');
            $table->string('nok_gender')->nullable()->after('nok_name');
            $table->string('nok')->nullable()->after('nok_name');
            $table->string('nok_beneficiary')->nullable()->after('nok_name');
            $table->string('nok_emergency_contact')->nullable()->after('nok_name');
            $table->date('nok_dob')->nullable()->after('nok_name');
            $table->string('nok_remark')->nullable()->after('nok_name');
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('eye_color')->nullable();
            $table->string('hair_color')->nullable();
            $table->string('identification_mark')->nullable();
            $table->string('bmi')->nullable();
            $table->string('boiler_suit_size')->nullable();
            $table->string('shoe_size')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('candidate', function (Blueprint $table) {
            $table->dropColumn([
                'middle_name',
                'gender',
                'religion',
                'marital_status',
                'license',
                'passport_issue_date',
                'passport_expiry_date',
                'cdc_number',
                'cdc_issue_date',
                'cdc_expiry_date',
                'photo_upload',
                'international_airport',
                'domestic_airport',
                'building_name',
                'house_no',
                'province',
                'nok_gender',
                'nok',
                'nok_beneficiary',
                'nok_emergency_contact',
                'nok_dob',
                'nok_remark',
                'height',
                'weight',
                'eye_color',
                'hair_color',
                'identification_mark',
                'bmi',
                'boiler_suit_size',
                'shoe_size'
            ]);
        });
    }
}
