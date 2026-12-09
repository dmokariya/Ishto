<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Product taxonomy: 8 top-level categories, their subcategories, and the
 * country/category mapping used by the catalogue filter.
 */
class CreateTaxonomyTables extends Migration
{
    public function up()
    {
        Schema::create('tbl_category', function (Blueprint $table) {
            $table->increments('c_id');
            $table->integer('cntry_id')->default(0);
            $table->string('c_name');
            $table->string('c_img');
            $table->tinyInteger('c_status')->default(0);
        });

        Schema::create('tbl_subcat', function (Blueprint $table) {
            $table->increments('i_id');
            $table->integer('i_catid');
            $table->string('i_subctname');
            $table->string('i_image');
            $table->string('gimg');
            $table->dateTime('i_crdate');
            $table->tinyInteger('i_status')->default(0);
        });

        Schema::create('tbl_category_country', function (Blueprint $table) {
            $table->increments('Id');
            $table->integer('ctr_id');
            $table->integer('cat_id');
        });
    }

    public function down()
    {
        Schema::drop('tbl_category_country');
        Schema::drop('tbl_subcat');
        Schema::drop('tbl_category');
    }
}
