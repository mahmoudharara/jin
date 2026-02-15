<?php

use Illuminate\Database\Seeder;

class CustomerAddressesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
       $customers  = \App\Customer::all();

        foreach ($customers as $customer){
//            $customer->update(['locations'=>$customer->address_data->pluck('location_id')->toArray()]);

            $customer->update(['locations' => array_map(function ($id) {
                return (int)$id;
            }, $customer->address_data->pluck('location_id')->toArray())]);
        }
    }
}
