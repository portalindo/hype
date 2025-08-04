<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnCodeDefaultUserAndAsset extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings_pendapatan', function (Blueprint $table) {
            if (!Schema::hasColumn('settings_pendapatan', 'code_composer')) {
                $table->text('code_composer')->nullable()->before('management_fee_percent');
            }
            if (!Schema::hasColumn('settings_pendapatan', 'code_asset')) {
                $table->text('code_asset')->nullable()->after('code_composer');
            }
        });
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'code_composer')) {
                $table->text('code_composer')->nullable()->after('id');
            }
        });
        Schema::table('assets', function (Blueprint $table) {
            if (!Schema::hasColumn('assets', 'code_asset')) {
                $table->text('code_asset')->nullable()->after('users_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
