<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;

class UnitsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('units')->insert([
            'name_ar' => 'حزمة',
            'name_tr' => '',
            'highest_quantity' => 50,
            'amount_increase' => 1,
            'active' => 1,
            'user_id' => 1,
        ]);
        DB::table('units')->insert([
            'name_ar' => 'كيلو',
            'name_tr' => '',
            'highest_quantity' => 10,
            'amount_increase' => 0.5,
            'active' => 1,
            'user_id' => 1,
        ]);
        DB::table('units')->insert([
            'name_ar' => 'حبة',
            'name_tr' => '',
            'highest_quantity' => 100,
            'amount_increase' => 1,
            'active' => 1,
            'user_id' => 1,
        ]);
    }
}
