<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * The product showcase. Each product carries up to eight image filenames in
 * img1..img8; there is no separate product/image relation in this schema
 * (tbl_item_images is a detached pool that the application never writes to).
 */
class CreateProductTables extends Migration
{
    public function up()
    {
        Schema::create('tbl_item', function (Blueprint $table) {
            $table->increments('i_id');
            $table->integer('i_catid');
            $table->integer('i_subct');
            $table->string('i_name');
            $table->text('i_desc');
            $table->integer('popularity')->default(0);
            $table->integer('i_userid');
            $table->string('img1');
            $table->string('img2');
            $table->string('img3');
            $table->string('img4');
            $table->string('img5');
            $table->string('img6')->nullable();
            $table->string('img7')->nullable();
            $table->string('img8')->nullable();
            $table->dateTime('i_crdate');
            $table->tinyInteger('i_status');
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();

            $table->index('i_userid');
            $table->index(['i_catid', 'i_subct']);
        });

        Schema::create('tbl_item_images', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('img');
        });
    }

    public function down()
    {
        Schema::drop('tbl_item_images');
        Schema::drop('tbl_item');
    }
}
