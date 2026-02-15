<?php

namespace Modules\Admin\Repositories;


use App\Locations;
use App\Orders;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Admin\Entities\BasicOrder;
use Modules\Admin\Entities\PreviousOrder;
use Modules\Admin\Entities\TodayOrder;
use Modules\Admin\Entities\TomorrowOrder;
use Modules\Admin\Http\Resources\OrderResource;
use Modules\Core\Repositories\Api\BaseRepository;

class OrderRepository extends BaseRepository
{
    /**
     * repo. items
     * @author WeSSaM
     * @var string
     */
    public $model = BasicOrder::class;
    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = OrderResource::class;


    /**
     * get Query
     * if user passed filter
     * otherwise
     * return the model
     * @return mixed
     * @throws \Exception
     */
    public function getQuery()
    {
        $q = parent::getQuery();
        $locations = auth()->user()->locations ;

        if (auth_user()->role_id == User::COUNTRY_MANAGER || auth_user()->role_id == User::MANAGER )
            $locations = Locations::where('country_id', auth_user()->current_country)->pluck('id')->toArray();

//        dd($locations);
//        $q->whereHas('location_data', function ($query) use ($locations) {
//            $query->whereIn('location_id', $locations);
//        });



        return $this->filteredQuery($q);
    }


    /**
     * get Query
     * if user passed filter
     * otherwise
     * return the model
     * @return mixed
     * @throws \Exception
     */
    public function originalQuery()
    {
        $q = parent::originalQuery();
        return $this->filteredQuery($q);
    }


    /**
     * @param $q
     * @return mixed
     * @author WeSSaM
     */
    public function filteredQuery($q)
    {
        switch ($this->model) {
            case PreviousOrder::class :
                $q = $q->whereHas('customer_data', function ($q) {
                    return $q->where('country_id', auth_user()->current_country);
                })->whereNotIn('order_date', [Carbon::now()->format('Y-m-d'), Carbon::now()->addDay()->format('Y-m-d')])
                    ->orderBy('order_date', 'desc');
                break;
            case TodayOrder::class :

                $q = $q->whereHas('customer_data', function ($q) {
                    return $q->where('country_id', auth_user()->current_country);
                })->whereDate('order_date', Carbon::now()->format('Y-m-d') );

                break;
            case TomorrowOrder::class :
                $q = $q->whereHas('customer_data', function ($q) {
                    return $q->where('country_id', auth_user()->current_country);
                })->whereDate('order_date', Carbon::now()->addDay());

                break;
        }

        return $q->search(request());
//        return $q;
    }

    /**
     * get single resource according to
     * the given id
     *
     * @param $id
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function find($id)
    {
//        ->setTotalCalculations()
        return Orders::find($id);
    }

    public function __orderBy()
    {
        return 'data->time->time_from';
    }

    /**
     * sort by asc or desc based on request
     * default is desc
     *
     * @return string
     * @author WeSSaM
     */
    public function __sortBy()
    {
        return 'asc';
    }
    public function update(Request $request, $id)
    {
        $model = Orders::find($id);

        $model->update($request->all());
        return $this->updated($model->refresh(), $request);
    }

}
