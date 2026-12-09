<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * The only seeder is DemoSeeder, which builds the synthetic demo network.
     * It is idempotent: if the users table already has rows it does nothing, so
     * `php artisan migrate --seed` is safe to run on every container start.
     *
     * @return void
     */
    public function run()
    {
        $this->call(DemoSeeder::class);
    }
}
