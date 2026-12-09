<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * Back-office login, editable email copy, the legacy chat rows and the site
 * config row that public/admin reads on its login screen.
 */
class CreateSupportTables extends Migration
{
    public function up()
    {
        Schema::create('admin', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username')->nullable();
            $table->string('password')->nullable();
            $table->string('email')->nullable();
            $table->string('image');
            $table->tinyInteger('status')->nullable();
        });

        Schema::create('email_templates', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type', 200)->nullable();
            $table->text('value')->nullable();
        });

        Schema::create('ishto_chat', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('sender')->nullable();
            $table->integer('reciever')->nullable();
            $table->string('message', 45)->nullable();
            $table->dateTime('c_date');
            $table->string('type', 45);
        });

        Schema::create('tbl_chat_data', function (Blueprint $table) {
            $table->increments('Id');
            $table->integer('Userid');
            $table->string('chat_file');
            $table->text('chat_jsn');
            $table->text('chatlst_jsn');
            $table->text('grplst_jsn');
            $table->tinyInteger('device_type');
        });

        Schema::create('tbl_sitename', function (Blueprint $table) {
            $table->increments('Id');
            $table->string('Name')->nullable();
            $table->string('Site_title');
            $table->string('Site_logo');
            $table->string('Fevicon');
        });

        // Contact form submissions (App\ContactUs).
        Schema::create('contact_us', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name', 1000)->nullable();
            $table->string('email', 1000)->nullable();
            $table->string('phone', 1000)->nullable();
            $table->string('subject', 1000)->nullable();
            $table->text('message')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function down()
    {
        Schema::drop('contact_us');
        Schema::drop('tbl_sitename');
        Schema::drop('tbl_chat_data');
        Schema::drop('ishto_chat');
        Schema::drop('email_templates');
        Schema::drop('admin');
    }
}
