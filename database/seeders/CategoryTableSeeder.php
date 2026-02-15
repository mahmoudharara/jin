<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;



class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('category')->insert([
            'name_ar' => 'الخضار',
            'name_tr' => '',
        ]);

        DB::table('category')->insert([
            'name_ar' => 'الفواكه',
            'name_tr' => '',
        ]);

        DB::table('category')->insert([
            'name_ar' => 'العروض',
            'name_tr' => '',
        ]);
    }
}
