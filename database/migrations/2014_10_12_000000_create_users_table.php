<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

/**
 * The Ishto account table.
 *
 * This is not Laravel's stock users table: the application authenticates
 * against the legacy `u_*` columns (see App\User, Auth\AuthController) and the
 * vendor code in public/admin reads the same rows. The column list mirrors the
 * recovered production schema, minus the indexes that only existed because of
 * the old hosting setup.
 */
class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('u_id');
            $table->string('u_uniqid');
            $table->string('fb_id', 1000)->nullable();
            $table->string('t_id', 1000)->nullable();
            $table->string('l_id', 1000)->nullable();
            $table->string('g_id', 1000)->nullable();
            $table->tinyInteger('login_status')->default(1);
            $table->string('u_name')->nullable();
            $table->string('u_firstnm');
            $table->string('u_lastnm');
            $table->string('u_email')->nullable();
            $table->string('u_wrkemail');
            $table->string('u_pass')->nullable();
            $table->text('u_addr')->nullable();
            $table->string('u_phone', 20)->nullable();
            $table->string('u_mcode');
            $table->string('u_mvcode');
            $table->string('reset_password_code')->nullable();
            $table->string('u_zip', 10)->nullable();
            $table->string('u_city');
            $table->string('u_state');
            $table->integer('u_country')->default(0);
            $table->string('u_image')->nullable();
            $table->string('cover_img');
            $table->string('u_verify', 150)->nullable();
            $table->tinyInteger('u_status')->default(0);
            $table->dateTime('created_at')->nullable();
            $table->timestamp('updated_at')->nullable();
            $table->rememberToken();
            $table->string('device_id');
            $table->tinyInteger('u_fb')->default(0);
            $table->tinyInteger('platform');
            $table->integer('bedge');
            $table->tinyInteger('pnoti_alrt')->default(1);
            $table->tinyInteger('alrt')->default(1);
            $table->tinyInteger('persnl_det')->default(1);
            $table->text('u_description');
            $table->string('u_subject');
            $table->string('u_link')->nullable();
            $table->string('adi_num_invites', 40)->default('Unlimited');

            $table->index('u_email');
            $table->index('u_name');
        });
    }

    public function down()
    {
        Schema::drop('users');
    }
}
