<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \Illuminate\Support\Facades\DB;

class FeaturesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //

        DB::table('features')->insert([
            'name_ar' => 'طازج',
            'name_tr' => '',
            'image_ar' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'image_tr' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'active' => 1,
            'user_id' => 1,
        ]);
        DB::table('features')->insert([
            'name_ar' => 'جديد',
            'name_tr' => '',
            'image_ar' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'image_tr' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'active' => 1,
            'user_id' => 1,
        ]);
        DB::table('features')->insert([
            'name_ar' => 'مميز',
            'name_tr' => '',
            'image_ar' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'image_tr' => 'https://dummyimage.com/600x400/000000/1925cc.png',
            'active' => 1,
            'user_id' => 1,
        ]);
    }
}
