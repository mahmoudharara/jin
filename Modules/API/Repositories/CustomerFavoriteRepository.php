<?php

namespace Modules\API\Repositories;


use App\Brands;
use App\Category;
//use Illuminate\Http\Request;

use App\CustomerFavorite;


use Illuminate\Http\Request;
use Modules\API\Http\Resources\CustomerFavoriteResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CustomerFavoriteRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = CustomerFavorite::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CustomerFavoriteResource::class;

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getQuery()
    {
        $q = parent::getQuery();
            $q = $q->where('customer_id', auth_customer()->id)->has('item');

        return $q;
    }

    /**
     * @param Request $request
     * @param null $model
     * @return array
     */
    protected function getAttributes(Request $request ,$model =null)
    {
        $data = $this->__serializeAttributes($request->all());
        $data['customer_id'] =auth_customer()->id ;

        return array_merge($data, $this->parseTranslatedAttributes($request));
    }



    public function delete($id)
    {
        $model = $this->model::where('customer_id',auth_customer()->id)->where('item_id' , $id);
//        $model->delete($id);
        $model->delete();
        return $model;
    }
}
