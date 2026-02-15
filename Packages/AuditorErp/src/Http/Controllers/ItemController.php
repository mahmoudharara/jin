<?php


namespace AuditorErp\Http\Controllers;


use Illuminate\Routing\Controller as BaseController;


class ItemController extends BaseController
{


    public function ItemsFromBody()
    {
        $body['Branch_ID'] = '2';
        $body['idCategory'] = '2';
        $body['Barcodes'] = ['6281053012316'];
        return  base_erp_send('ItemsFromBody', 'post' ,$body );
//        return  base_erp_send('Items', 'GET' ,$body );
    }
}
