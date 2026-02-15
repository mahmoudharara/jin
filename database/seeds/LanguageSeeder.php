<?php

use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


    $data = [
        [ 'key' => 'ar', 'value' => 'العربية', 'icon' => 'ar.png','direction'=>'rtl'],
        [ 'key' => 'en', 'value' => 'English', 'icon' => 'er.png','direction'=>'ltr'],
        [ 'key' => 'tr', 'value' => 'Turkish', 'icon' => 'tr.png','direction'=>'ltr'],
    ];

        \Illuminate\Support\Facades\DB::table('languages')->insert($data);

    }
}
