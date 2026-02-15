<?php

namespace Modules\Admin\Repositories;


use App\CustomerNotification;
use App\CustomerNotificationSender;
use App\Locations;
use App\Notification;
use App\User;
use Illuminate\Http\Request;
use Modules\Core\Http\Resources\BaseResource;
use Modules\Core\Repositories\Api\BaseRepository;

class NotificationRepository extends BaseRepository
{
    /**
     * repo. NotificationRepository
     * @author WeSSaM
     * @var string
     */
    public $model = Notification::class;

    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = BaseResource::class;

    public function getQuery()
    {
        $q = parent::getQuery();

//        $locations = auth()->user()->locations;
//
//        if (auth_user()->role_id == User::MANAGER  || auth_user()->role_id == User::COUNTRY_MANAGER  )
//            $locations = Locations::where('country_id', auth_user()->current_country)->pluck('id')->toArray();
//
//        dd($locations);
//
//        $q->whereHas('customer', function ($query) use ($locations) {
//            $query->whereIn('locations', $locations);
//        })
//            ->orWhereHas('order.location_data', function ($query) use ($locations) {
//                $query->whereIn('location_id', $locations);
//            })->get();


        return $q;
    }




}
