<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Country and region lookup tables. Countries are referenced by users.u_country
 * and by the product category/country filter.
 */
class CreateReferenceTables extends Migration
{
    public function up()
    {
        Schema::create('tbl_region', function (Blueprint $table) {
            $table->increments('rid');
            $table->string('rname');
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->increments('ctr_id');
            $table->integer('rid')->default(0);
            $table->string('ctr_code', 16)->nullable();
            $table->string('ctr_name', 64)->nullable();
            $table->string('ctr_pid')->nullable()->comment('Phone code');
            $table->string('ctr_image');
            $table->tinyInteger('ctr_status')->default(1);
            $table->float('fuel_cost')->default(0);
        });
    }

    public function down()
    {
        Schema::drop('countries');
        Schema::drop('tbl_region');
    }
}
