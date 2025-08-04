<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateWithdrawHis1Table extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {   
        Schema::create('withdraw_rekap', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('users_id');
            $table->foreign('users_id')->references('id')->on('users')->onDelete('cascade');
            $table->enum('status',['upload_csv','permintaan_wd','tolak_wd','konfirmasi_wd','bukti_transfer','upload_pajak','selesai'])->nullable()->default('permintaan_wd');
            $table->double('total_gross_royalti')->nullable()->default(0);
            $table->double('management_fee')->nullable()->default(0);
            $table->integer('gross_royalti')->nullable()->default(0);
            $table->double('pph23')->nullable()->default(0);
            $table->double('nppn')->nullable()->default(0);
            $table->double('total_net_royalti')->nullable()->default(0);
            $table->string('dokumen_bukti_transfer',255)->nullable();
            $table->string('dokumen_pajak',255)->nullable();
            $table->timestamps();
        });
    
        Schema::create('withdraw_detail', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('pendapatan_id');
            $table->foreign('pendapatan_id')->references('id')->on('pendapatan')->onDelete('cascade');
            $table->unsignedBigInteger('withdraw_rekap_id');
            $table->foreign('withdraw_rekap_id')->references('id')->on('withdraw_rekap')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('withdraw_his_1');
    }
}
