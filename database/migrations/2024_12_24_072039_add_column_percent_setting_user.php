<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnPercentSettingUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'management_fee_percent')) {
                $table->integer('management_fee_percent')->nullable()->after('email');
            }
            if (!Schema::hasColumn('users', 'pph23_percent')) {
                $table->integer('pph23_percent')->nullable()->after('management_fee_percent');
            }
            if (!Schema::hasColumn('users', 'nppn_percent')) {
                $table->integer('nppn_percent')->nullable()->after('pph23_percent');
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
