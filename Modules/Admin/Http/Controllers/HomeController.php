<?php


namespace Modules\Admin\Http\Controllers;


use App\Country;
use App\Http\Controllers\Controller;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\ChatResource;
use Modules\Admin\Repositories\ContactRepository;
use Modules\Admin\Repositories\CustomerRepository;
use Modules\Admin\Repositories\OrderRepository;
use Modules\Core\Repositories\FirestoreRepository;

class HomeController extends Controller
{

    protected $customerRepositoryInstance;
    protected $orderRepositoryInstance;
    protected $contactRepository;
    protected $firestoreRepository;

    /**
     * create new customer and orders repo.
     * call parent constructor
     *
     * HomeController constructor.
     * @author WeSSaM
     */
    public function __construct()
    {
        $this->contactRepository = app()->make(ContactRepository::class);
        $this->customerRepositoryInstance = app()->make(CustomerRepository::class);
        $this->orderRepositoryInstance = app()->make(OrderRepository::class);
        $this->firestoreRepository = app()->make(FirestoreRepository::class);
        parent::__construct();
    }


    public function index(Request $request)
    {
        $country_id = auth_user()->current_country;
        $country = Country::find($country_id);
        $path = 'apps/' . $country->app_id . '/countries/' . $country_id . '/conversation';


        $documents = $this->firestoreRepository->getRef($path)->documents();
        $messages = [];
        if ($documents) {
            foreach ($documents as $document) {

                if ($document)
                    $messages[] = (new ChatResource($document->data()))->toArray($request);
            }
        }


        $data['customers'] = $this->customerRepositoryInstance->takeWithResource(5);
        $data['today_orders'] = $this->orderRepositoryInstance->takeWithResource(5, function ($q) {
            return $q->whereDate('order_date', Carbon::today())->take(5)->get();
        });
        $data['tomorrow_orders'] = $this->orderRepositoryInstance->takeWithResource(5, function ($q) {
            return $q->whereDate('order_date', Carbon::tomorrow())->take(5)->get();
        });
//        $data['messages'] = $this->contactRepository->takeWithResource(5);
        $data['messages'] = $messages;

        $data['customer_count'] = $this->customerRepositoryInstance->getQuery()->count();
        $data['order_today'] = [
            'total' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today())->sum('total'),
            'count' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today())->count(),
        ];
        $data['order_tomorrow'] = [
            'total' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::tomorrow())->sum('total'),
            'count' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::tomorrow())->count(),
        ];
        $data['order_last_week'] = [
            'total' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(7))->sum('total'),
            'count' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(7))->count(),
        ];
        $data['order_last_month'] = [
            'total' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(30))->sum('total'),
            'count' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(30))->count(),
        ];
        $data['order_last_year'] = [
            'total' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(30))->sum('total'),
            'count' => $this->orderRepositoryInstance->getQuery()->where('created_at', '>', Carbon::today()->subDays(30))->count(),
        ];
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully'), $data);
    }


}

