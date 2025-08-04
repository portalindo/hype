<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnWdPendapatanPerbulan extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('pendapatan', function (Blueprint $table) {
            if (!Schema::hasColumn('pendapatan', 'status')) {
                $table->enum('status',['upload_csv','permintaan_wd','konfirmasi_wd','selesai'])->nullable()->default('upload_csv')->after('total_net_royalti');
            }
            if (!Schema::hasColumn('pendapatan', 'bukti_wd')) {
                $table->string('bukti_wd',255)->nullable()->after('status');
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
