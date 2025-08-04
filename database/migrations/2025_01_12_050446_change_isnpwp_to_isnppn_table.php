<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeIsnpwpToIsnppnTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'isnpwp')) {
                $table->boolean('isnpwp')->nullable()->default(true)->change();
            }
            if (!Schema::hasColumn('users', 'isnppn')) {
                $table->renameColumn('isnpwp','isnppn');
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
        Schema::table('isnppn', function (Blueprint $table) {
            //
        });
    }
}
