<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class MasterAksesLevel extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::dropIfExists('master_akses_level');
        Schema::create('master_akses_level', function (Blueprint $table) {
            $table->id();
            $table->string('menu',100);
            $table->boolean('isactive')->default(true)->nullable();
            $table->boolean('view')->default(true)->nullable();
            $table->boolean('create')->default(true)->nullable();
            $table->boolean('update')->default(true)->nullable();
            $table->boolean('delete')->default(true)->nullable();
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
        //
    }
}
