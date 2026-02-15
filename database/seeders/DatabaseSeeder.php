<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
//        $this->call(UsersTableSeeder::class);
//        $this->call(CategoryTableSeeder::class);
//        $this->call(UnitsTableSeeder::class);
//        $this->call(FeaturesTableSeeder::class);
//        $this->call(ItemsTableSeeder::class);
//        $this->call(ProductsTableSeeder::class);
//        $this->call(LanguageSeeder::class);
//        $this->call(TransactionsSeeder::class);
        $this->call(CustomerAddressesTableSeeder::class);
    }
}
