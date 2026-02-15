<?php


namespace Modules\Admin\Http\Controllers;

use App\Customer;
use App\Exports\Admin\CustomersExport;
use App\Exports\Admin\OrdersExport;
use App\Exports\Admin\PurchasesExport;
use App\Exports\Admin\SalesExport;
use App\Http\Controllers\Controller;
use App\OrderItems;
use App\StoreItemTransactions;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Modules\Admin\Entities\BasicOrder;
use Modules\Admin\Http\Resources\CustomerResource;
use Modules\Admin\Http\Resources\OrderItemResource;
use Modules\Admin\Http\Resources\OrderResource;
use Modules\Admin\Http\Resources\StoreItemTransactionResource;
use Modules\Admin\Repositories\CustomerRepository;
use Modules\Admin\Repositories\OrderRepository;


class ReportController extends Controller


{
    protected $customerRepositoryInstance;
    protected $orderRepositoryInstance;

    /**
     * init repo's
     * call parent constructor.
     * ReportController constructor.
     *
     *
     * @author WeSSaM
     */
    public function __construct()
    {
        $this->customerRepositoryInstance = app()->make(CustomerRepository::class);
        $this->orderRepositoryInstance = app()->make(OrderRepository::class);
        parent::__construct();
    }

    /**
     * @return array|\Illuminate\Contracts\Translation\Translator|string|null
     */
    public static function getModelName()
    {
        return trans('admin.report');
    }

    /**
     * create customer report
     *
     * @param Request $request
     * @return mixed
     */

    public function customers(Request $request)
    {
        $customer_collection = Customer::search($request)->get();
//        dd($customer_collection);
        $customers = CustomerResource::collection($customer_collection)->toArray($request);
        $fileName = $this->generateFileName("customers_report");
        Excel::store(new CustomersExport($customers), "uploads/files/$fileName");
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully'), ['link' => url("files/$fileName")]);

    }

    /**
     * create item report
     *
     * @param Request $request
     * @return mixed
     */

    public function item(Request $request)
    {


    }

    /**
     * create order report
     *
     * @param Request $request
     * @return mixed
     */

    public function orders(Request $request)
    {
        $orders = OrderResource::collection(BasicOrder::searchReport($request)->get())->toArray($request);

        $fileName = $this->generateFileName("orders_report");
        Excel::store(new OrdersExport($orders), "uploads/files/$fileName");
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully'), ['link' => url("files/$fileName")]);
    }

    /**
     * create sales report
     *
     * @param Request $request
     * @return mixed
     */
    public function sales(Request $request)
    {
        $items =  OrderItemResource::collection(OrderItems::where('item_id' , $request->item_id)->get())->toArray($request);;
        $fileName = $this->generateFileName("items_report");
        Excel::store(new SalesExport($items), "uploads/files/$fileName");
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully'), ['link' => url("files/$fileName")]);

    }
   /**
     * create sales purchases
     *
     * @param Request $request
     * @return mixed
     */
    public function purchases(Request $request)
    {
        $purchases =  StoreItemTransactionResource::collection(StoreItemTransactions::where('item_id' , $request->item_id)->where('transaction_type_id' , 3)->get())->toArray($request);;
        $fileName = $this->generateFileName("purchases_report");
        Excel::store(new PurchasesExport($purchases), "uploads/files/$fileName");
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully'), ['link' => url("files/$fileName")]);

    }

    /**
     * create user (admins table) report
     *
     * @param Request $request
     */
    public function user(Request $request)
    {


    }

    /**
     * @param $file
     * @return string
     * @author WeSSaM
     */
    public function generateFileName($file)
    {
        return $file . "_" . time() . mt_rand() . ".xlsx";
    }

}

