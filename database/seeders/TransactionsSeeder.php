<?php

namespace Database\Seeders;
use \Illuminate\Support\Facades\DB;

use Illuminate\Database\Seeder;
class TransactionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        DB::table('transactions')->where('id', 1)->update(['name' => '{"ar": "نقل من مخزن لمخزن", "en": "نقل من مخزن لمخزن", "tr": "نقل من مخزن لمخزن"} ']);
        DB::table('transactions')->where('id', 2)->update(['name' => '{"ar": "مبيعات", "en": "مبيعات", "tr": "مبيعات"}']);
        DB::table('transactions')->where('id', 3)->update(['name' => '{"ar": "مشتريات", "en": "مشتريات", "tr": "مشتريات"}']);
        DB::table('transactions')->where('id', 4)->update(['name' => '{"ar": "رصيد افتتاحي", "en": "رصيد افتتاحي", "tr": "رصيد افتتاحي"}']);
        DB::table('transactions')->where('id', 5)->update(['name' => '{"ar": "هدية مشتريات", "en": "هدية مشتريات", "tr": "هدية مشتريات"} ']);
        DB::table('transactions')->where('id', 6)->update(['name' => '{"ar": "هدية مبيعات", "en": "هدية مبيعات"}, "tr": "هدية مبيعات"}']);
        DB::table('transactions')->where('id', 7)->update(['name' => '{"ar": "فاسدة / منتهي الصلاحية  ", "en": "فاسدة / منتهي الصلاحية ", "tr": "فاسدة / منتهي الصلاحية "} ']);
        DB::table('transactions')->where('id', 8)->update(['name' => '{"ar": "مرجع شراء ", "en": "مرجع شراء"}, "tr": "مرجع شراء"}']);
        DB::table('transactions')->where('id', 9)->update(['name' => '{"ar": "مرجع شراء ", "en": "مرجع شراء"}, "tr": "مرجع شراء"}']);
        DB::table('transactions')->where('id', 10)->update(['name' => '{"ar": "نقل من مخزن  ", "en": "نقل من مخزن "}, "tr": "نقل من مخزن "}']);
        DB::table('transactions')->where('id', 11)->update(['name' => '{"ar": "نقل الى مخزن   ", "en": "نقل الى مخزن  "}, "tr": "نقل الى مخزن  "}']);

    }
}
