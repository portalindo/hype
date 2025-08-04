<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeCode extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('settings_pendapatan', function (Blueprint $table) {
            if (Schema::hasColumn('settings_pendapatan', 'code_composer')) {
                $table->string('code_composer',10)->change();
            }
            if (Schema::hasColumn('settings_pendapatan', 'code_asset')) {
                $table->string('code_asset',10)->change();
            }
        });
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'code_composer')) {
                $table->string('code_composer',10)->change();
            }
        });
        Schema::table('assets', function (Blueprint $table) {
            if (Schema::hasColumn('assets', 'code_asset')) {
                $table->string('code_asset',10)->change();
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
