<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach (explode(";\n", file_get_contents(database_path('demo.sql'))) as $statement) {
                if (trim($statement) !== '') {
                    DB::statement($statement);
                }
            }
        });
    }
}
