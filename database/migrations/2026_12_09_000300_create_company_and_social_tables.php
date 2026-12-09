<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Company profiles, the follow graph and supplier-to-supplier reviews.
 */
class CreateCompanyAndSocialTables extends Migration
{
    public function up()
    {
        Schema::create('tbl_companydet', function (Blueprint $table) {
            $table->increments('c_id');
            $table->integer('u_id');
            $table->string('c_name')->nullable();
            $table->text('c_address')->nullable();
            $table->string('c_city')->nullable();
            $table->string('c_zip', 200)->nullable();
            $table->string('c_state')->nullable();
            $table->integer('c_country')->nullable();
            $table->string('c_phone', 200)->nullable();
            $table->string('c_fax', 200)->nullable();
            $table->string('int');
            $table->string('mail')->nullable();
            $table->string('img');
            $table->string('web')->nullable();
            $table->integer('c_regyr');
            $table->string('about')->nullable();
            $table->integer('c_noemp');
        });

        Schema::create('tbl_follower', function (Blueprint $table) {
            $table->increments('f_id');
            $table->integer('frm_uid');
            $table->integer('to_uid');
            $table->dateTime('cdate');

            $table->index(['frm_uid', 'to_uid']);
        });

        Schema::create('tbl_review', function (Blueprint $table) {
            $table->increments('re_id');
            $table->integer('re_from');
            $table->integer('re_to');
            $table->text('re_text');
            $table->integer('re_quality');
            $table->integer('re_quanity');
            $table->integer('re_resp');
            $table->float('re_avg');
            $table->dateTime('re_date');
            $table->tinyInteger('re_status')->default(1);
        });
    }

    public function down()
    {
        Schema::drop('tbl_review');
        Schema::drop('tbl_follower');
        Schema::drop('tbl_companydet');
    }
}
