<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnFilenamePendapatan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendapatan', function (Blueprint $table) {
            if (!Schema::hasColumn('pendapatan', 'filename')) {
                $table->string('filename')->nullable()->after('id');
            }
            if (!Schema::hasColumn('pendapatan', 'description')) {
                $table->text('description')->nullable()->after('filename');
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
