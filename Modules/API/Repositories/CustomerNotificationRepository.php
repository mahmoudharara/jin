<?php

namespace Modules\API\Repositories;


use App\Brands;
use App\Category;
//use Illuminate\Http\Request;

use App\Customer;
use App\CustomerFavorite;


use App\CustomerNotification;
use Carbon\Carbon;
use Firebase\FCM\Models\Notification;
use Illuminate\Http\Request;
use Modules\API\Http\Resources\CustomerFavoriteResource;
use Modules\API\Http\Resources\CustomerNotificationResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CustomerNotificationRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Notification::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CustomerNotificationResource::class;

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getQuery()
    {

        $q = parent::getQuery();
            $q = $q->where(['model_type'=> Customer::class,'model_id'=>auth_customer()->id]);


        return $q;
    }

    /**
     * @param Request $request
     * @param null $model
     * @return array
     */
    protected function getAttributes(Request $request ,$model= null)
    {
        $data = $this->__serializeAttributes($request->all());


        return array_merge($data, $this->parseTranslatedAttributes($request));
    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     *
     * @throws \Exception
     * @author WeSSaM
     */
    public function update(Request $request, $id)
    {
        $model = $this->getQuery()->findOrFail($id);

        $model->update([
            'seen_at'=>Carbon::now()
        ]);

        return $this->updated($model->refresh(), $request);
    }



}
