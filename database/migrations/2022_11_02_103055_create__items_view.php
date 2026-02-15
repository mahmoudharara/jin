<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateItemsView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    /**
     * Reverse the migrations.
     *
     * @return void
     */
//SELECT
//market.item_id as id,
//market.sub_category_id,
//market.category_id,
//items.name,
//items.image,
//items.unit,
//items.active,
//items.barcode,
//items.image_link,
//items.hint_note,
//items.has_note,
//items.highest_quantity,
//items.description,
//items.country_id as country_id,
//sulala_items.price ,
//sulala_items.quantity,
//brands.name as brand_name,
//features.image as feature_image,
//features.name as   feature_name
//
//
//
//FROM market
//
//JOIN items   ON market.item_id = items.id
//LEFT JOIN sulala_items ON items.barcode = sulala_items.barcode
//LEFT JOIN brands   ON items.brands_id = brands.id
//LEFT JOIN features   ON items.feature_id = features.id
//
//WHERE items.active = 1    ;


    public function up()
    {
        \Illuminate\Support\Facades\DB::statement($this->dropView());
        \Illuminate\Support\Facades\DB::statement($this->createView());
    }



    /**
     * Reverse the migrations.
     *
     * @return void
     */
    private function createView(): string
    {
        return <<<SQL
            CREATE VIEW items_view AS
                   SELECT
                    items.id ,
                    items.sub_category_id,
                    items.category_id,
                    items.name,
                    items.image,
                    items.unit,
                    items.active,
                    items.barcode,
                    items.image_link,
                    items.hint_note,
                    items.has_note,
                    items.highest_quantity,
                    items.description,
                    items.country_id as country_id,
                    sulala_items.price ,
                    sulala_items.quantity,
                    brands.name as brand_name,
                    features.image as feature_image,
                    features.name as   feature_name



                FROM items

               LEFT JOIN sulala_items ON items.barcode = sulala_items.barcode
               LEFT JOIN brands   ON items.brands_id = brands.id
               LEFT JOIN features   ON items.feature_id = features.id
                    WHERE  items.active = 1   ;




            SQL;


  }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    private function dropView(): string
    {
        return <<<SQL

            DROP VIEW IF EXISTS `items_view`;
            SQL;
    }
}
