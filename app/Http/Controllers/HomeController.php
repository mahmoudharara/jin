<?php

namespace App\Http\Controllers;

use App\Order;
use App\Places;
use App\CustomerPlaces;

use App\Providers\FCMServiceProvider;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Orders;
use App\OrderItems;
use App\Customer;
use App\PazarLocations;
use App\CustomerAddresses;
use App\Locations;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    private $FCM;

    public function __construct()
    {
        $this->FCM = new FCMServiceProvider();
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {

//        $ids = Customer::pluck('id');
//        $cust = CustomerAddresses::whereIn('customer_id',$ids)->get();
//
//
//        foreach ($cust as $c){
//            if(!empty($c->compound_name)){
//                $insert[] = [
//                    'customer_id' => $c->customer_id,
//                    'address_id' => $c->id,
//                    'place_id' => 3,
//                    'details' => $c->compound_name,
//                ];
//            }
//
//            if(!empty($c->building_number)) {
//                $insert1[] = [
//                    'customer_id' => $c->customer_id,
//                    'address_id' => $c->id,
//                    'place_id' => 4,
//                    'details' => $c->building_number,
//                ];
//            }
//            if(!empty($c->apartment_number)) {
//                $insert2[] = [
//                    'customer_id' => $c->customer_id,
//                    'address_id' => $c->id,
//                    'place_id' => 5,
//                    'details' => $c->apartment_number,
//                ];
//            }
//            if(!empty($c->floor_number)) {
//                $insert3[] = [
//                    'customer_id' => $c->customer_id,
//                    'address_id' => $c->id,
//                    'place_id' => 6,
//                    'details' => $c->floor_number,
//                ];
//            }
//            if(!empty($c->other_details)) {
//                $insert4[] = [
//                    'customer_id' => $c->customer_id,
//                    'address_id' => $c->id,
//                    'place_id' => 7,
//                    'details' => $c->other_details,
//                ];
//            }
//        }
//
//        if(isset($insert)){
//            CustomerPlaces::insert($insert);
//        }
//        if(isset($insert1)){
//            CustomerPlaces::insert($insert1);
//        }
//        if(isset($insert2)){
//            CustomerPlaces::insert($insert2);
//        }
//        if(isset($insert3)){
//            CustomerPlaces::insert($insert3);
//        }
//        if(isset($insert4)){
//            CustomerPlaces::insert($insert4);
//        }
//
//        dd($cust);



//
//        if($obj){
//            AppsCountry::where('apps_id',$id)->delete();
//            foreach ($request->country as $row){
//                $insert[] = [
//                    'apps_id' => $obj->id,
//                    'country_id' => $row
//                ];
//            }
//
//            AppsCountry::insert($insert);
//
//        }

        $roles = str_replace('[','',auth()->user()->locations);
        $roles = str_replace(']','',$roles);
        $loc = explode(',',$roles);






            $countCat1 = OrderItems::join('items', 'items.id', '=', 'order_items.item_id')->where('items.category_id', 1)->select([
                'items.id as items_id', 'items.category_id as item_category', 'order_items.*'
            ])->count();
            $countCat2 = OrderItems::join('items', 'items.id', '=', 'order_items.item_id')->where('items.category_id', 2)->select([
                'items.id as items_id', 'items.category_id as item_category', 'order_items.*'
            ])->count();
            $countCat3 = OrderItems::join('items', 'items.id', '=', 'order_items.item_id')
                ->where('items.category_id', 3)
                ->select([
                'items.id as items_id', 'items.category_id as item_category', 'order_items.*'
            ])->count();

        $chartjs = app()->chartjs
            ->name('lineChartTest')
            ->type('pie')
            ->size(['width' => 200, 'height' => 100])
            ->labels([trans('panel.offers'), trans('panel.fruits'), trans('panel.vegetables')])
            ->datasets([
                [
                    //"label" => "My First dataset",
                    'backgroundColor' => [
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                    ],
                    'data' => [
                        "$countCat1",
                        "$countCat2",
                        "$countCat3"
                    ],
                ]
            ])
            ->options([

            ]);



        if(auth()->user()->locations != 1){
            $day1 = Orders::with('location_data.location')->
            where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-6 days")))
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day2 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-5 days")))->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day3 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-4 days")))->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day4 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-3 days")))->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day5 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-2 days")))->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day6 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-1 days")))->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })

                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day7 = Orders::where('order_date', date('Y-m-d'))->whereHas('location_data', function ($query) use ($loc) {
                $query->whereIn('location_id', $loc);
            })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();

        }else{
            $day1 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-6 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();


            $day2 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-5 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day3 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-4 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day4 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-3 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day5 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-2 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day6 = Orders::where('order_date', date('Y-m-d', strtotime(date('Y-m-d') . "-1 days")))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $day7 = Orders::where('order_date', date('Y-m-d'))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
        }

        $chartjs2 = app()->chartjs
            ->name('BarChartTest')
            ->type('bar')
            ->size(['width' => 200, 'height' => 100])
            ->labels([
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(6)))),
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(5)))),
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(4)))),
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(3)))),
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(2)))),
                $this->GetDayNameArabic(date('l', strtotime(Carbon::now()->subDay(1)))),
                $this->GetDayNameArabic(date('l')),
            ])
            ->datasets([
                [
                    "label" => trans('panel.sales') . '-' . trans('panel.days'),
                    'backgroundColor' => [
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                    ],
                    'data' => [
                        $day1, $day2, $day3, $day4, $day5, $day6, $day7
                    ],
                ]
            ])
            ->options([
                'scales' => [
                    'yAxes' => [
                        [
                            'ticks' => [
                                'beginAtZero' => true
                            ]
                        ]
                    ]
                ]
            ]);
        //////////////////////////////////////////////////////////////

        if(auth()->user()->locations != 1){
            $week1 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(21))
                ->where('order_date', '>', Carbon::now()->subDay(28))
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();
            $week2 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(14))
                ->where('order_date', '>', Carbon::now()->subDay(21))
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })

                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();
            $week3 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(7))
                ->where('order_date', '>', Carbon::now()->subDay(14))
                ->WhereIn('location_id',$loc)
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();

            $week4 = Orders::
            where('order_date', '<=', date('Y-m-d'))
                ->where('order_date', '>', Carbon::now()->subDay(7))
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();

        }else{
            $week1 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(21))
                ->where('order_date', '>', Carbon::now()->subDay(28))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();
            $week2 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(14))
                ->where('order_date', '>', Carbon::now()->subDay(21))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();
            $week3 = Orders::
            where('order_date', '<=', Carbon::now()->subDay(7))
                ->where('order_date', '>', Carbon::now()->subDay(14))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();

            $week4 = Orders::
            where('order_date', '<=', date('Y-m-d'))
                ->where('order_date', '>', Carbon::now()->subDay(7))
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
                ->count();
        }



        $chartjs3 = app()->chartjs
            ->name('LineChartTest')
            ->type('line')
            ->size(['width' => 200, 'height' => 100])
            ->labels([
                trans('panel.firstWeek'),
                trans('panel.secondWeek'),
                trans('panel.thirdWeek'),
                trans('panel.thisWeek'),
            ])
            ->datasets([
                [
                    "label" => trans('panel.sales') . '-' . trans('panel.weeks'),
                    'backgroundColor' => [
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                        "rgba(" . $this->RGBA() . ")",
                    ],
                    'data' => [
                        $week1, $week2, $week3, $week4,
                    ],
                ]
            ])
            ->options([
                'scales' => [
                    'yAxes' => [
                        [
                            'ticks' => [
                                'beginAtZero' => true
                            ]
                        ]
                    ]
                ]
            ]);

//////////////////////////////////////////////////1
        if(auth()->user()->locations != 1){
            $orderCount = Orders::whereDate('order_date', Carbon::now()->addDay())
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })
               ;

            //$orderTotal = Orders::where('order_date', '=', date('Y-m-d'))->sum('total');
            $orderTotal = Orders::whereDate('order_date', Carbon::now()->addDay())
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                });
            $month1 = Orders::where('order_date', '<', Carbon::now())
                ->where('order_date', '>=', Carbon::now()->subMonth())
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->sum('total');

            $monthCount = Orders::where('order_date', '<', Carbon::now())
                ->where('order_date', '>=', Carbon::now()->subMonth())
                ->whereHas('location_data', function ($query) use ($loc) {
                    $query->whereIn('location_id', $loc);
                })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();

            $OneOrder = Orders::whereHas('location_data', function ($query) use ($loc) {
                $query->whereIn('location_id', $loc);
            })
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->avg('total');

        }else{
            $orderCount = Orders::whereDate('order_date', Carbon::now()->addDay())
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                });

            //$orderTotal = Orders::where('order_date', '=', date('Y-m-d'))->sum('total');
            $orderTotal = Orders::whereDate('order_date', Carbon::now()->addDay())
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                });
            //dd($orderTotal);
            $month1 = Orders::where('order_date', '<', Carbon::now())
                ->where('order_date', '>=', Carbon::now()->subMonth())
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                });

            $monthCount = Orders::where('order_date', '<', Carbon::now())
                ->where('order_date', '>=', Carbon::now()->subMonth())
                ->whereHas('customer_details', function ($query){
                    $query->where('country_id',auth()->user()->current_country);
                })->count();

            $OneOrder = Orders::whereHas('customer_details', function ($query){
                $query->where('country_id',auth()->user()->current_country);
            })->avg('total');
        }
        //$orderCount = Orders::where('order_date', '=', date('Y-m-d'))->count();

        $customerCount = Customer::where('country_id',auth()->user()->current_country);
        if(is_array(json_decode(auth()->user()->locations))  && auth()->user()->role_id != 4 &&   auth()->user()->role_id != 5) {

            $customerCount =   $customerCount->whereHas('address_data', function ($query)   {
                $query->whereIn('location_id',json_decode(auth()->user()->locations));
            });

        }
        $customerCount = $customerCount->count();
//        if ( auth()->user()->role_id == 4 ||   auth()->user()->role_id == 5){
            $customerLastWeekCount = Customer::where('created_at', '>=', Carbon::now()->subDay(7))
                ->where('country_id',auth()->user()->current_country)->count();
            $customerLastMonthCount = Customer::where('created_at', '>=', Carbon::now()->subMonth(1))
                ->where('country_id',auth()->user()->current_country)->count();
//        }






        try {
            $totalOrderMonth = $month1 / $customerCount;

            $totalOneOrderMonth = $month1 / $monthCount;
        } catch (\Exception $e) {
            $totalOrderMonth = 0;

            $totalOneOrderMonth = 0;
        }



        $orderCount_n = Orders::whereDate('order_date', Carbon::now())
            ->whereHas('customer_details', function ($query){
                $query->where('country_id',auth()->user()->current_country);
            });
        $locations = [];

        $orderTotal_n = Orders::whereDate('order_date', Carbon::now())
            ->whereHas('customer_details', function ($query){
                $query->where('country_id',auth()->user()->current_country);
            });

        if (Auth::user()->role_id != 4 && Auth::user()->role_id != 5) {
            if (count(json_decode(Auth::user()->locations))) {
                $locations = json_decode(Auth::user()->locations);
            }
        } else {
            $locations = Locations::where('country_id', auth()->user()->current_country)->pluck('id')->toArray();
        }

        if (count($locations)) {
            $orderTotal_n = $orderTotal_n->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            $orderCount_n = $orderCount_n->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            $orderCount = $orderCount->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            $orderTotal = $orderTotal->whereHas('location_data', function ($query) use ($locations) {
                $query->whereIn('location_id', $locations);
            });

            }
        $orderTotal_n = $orderTotal_n->get()->sum('total');
        $orderCount_n = $orderCount_n->count();
        $orderTotal= $orderTotal->get()->sum('total');
        $orderCount = $orderCount->count();

        $days = [
            'NotFound' => trans('panel.notFount'),
            'Saturday' => trans('panel.saturday'),
            'Sunday' => trans('panel.sunday'),
            'Monday' => trans('panel.monday'),
            'Tuesday' => trans('panel.tuesday'),
            'Wednesday' => trans('panel.wednesday'),
            'Thursday' => trans('panel.thursday'),
            'Friday' => trans('panel.friday'),
        ];

        return view('home', [
            'chartjs' => $chartjs,
            'chartjs2' => $chartjs2,
            'chartjs3' => $chartjs3,
            'days' => $days,
            'orderCount' => $orderCount,
            'orderTotal' => number_format((float)$orderTotal, 2, '.', ''),
            'orderCount_n' => $orderCount_n,
            'orderTotal_n' => number_format((float)$orderTotal_n, 2, '.', ''),
            'customerLastWeekCount' => $customerLastWeekCount,
            'customerLastMonthCount' => $customerLastMonthCount,
            'totalOrderMonth' => number_format((float)$totalOrderMonth, 2, '.', ''),
            'totalOneOrderMonth' => number_format((float)$totalOneOrderMonth, 2, '.', ''),
            'OneOrder' => number_format((float)$OneOrder, 2, '.', ''),
            'customerCount' => $customerCount,
            'config' => DB::table('app_config')->where('id', 1)->first()
        ]);
    }

    public function RGBA()
    {
        $rgbColor = array();
        foreach (array('r', 'g', 'b') as $color) {
            //Generate a random number between 0 and 255.
            $rgbColor[$color] = mt_rand(0, 255);
        }

        return implode(',', $rgbColor);
    }

    public function GetDayNameArabic($key)
    {

        $days = [
            'Saturday' => trans('panel.saturday'),
            'Sunday' => trans('panel.sunday'),
            'Monday' => trans('panel.monday'),
            'Tuesday' => trans('panel.tuesday'),
            'Wednesday' => trans('panel.wednesday'),
            'Thursday' => trans('panel.thursday'),
            'Friday' => trans('panel.friday'),
        ];

        return $days[$key];

    }

    public function EditLocations()
    {
        $locations = PazarLocations::all();
        return view('Admin.System..Locations.test', ['locations' => $locations]);
    }

    public function UpdateLocations(Request $request)
    {
        PazarLocations::where('id', '>', 0)->delete();
        foreach ($request->lats as $lat) {
            $lats = explode(',', $lat);
            $obj = new PazarLocations();
            $obj->lat = current($lats);
            $obj->lng = end($lats);
            $obj->user_id = Auth::id();
            $obj->save();
        }
        return 1;
    }


    public function UpdateCloseDay(Request $request)
    {
        $value = $request->value;
        DB::table('app_config')->where('id', 1)->update([
            'close_day' => $value
        ]);
    }


    public function ViewSocial()
    {
        $config = DB::table('app_config')
            ->where('country_id',auth()->user()->current_country)
//            ->where('id', 1)
            ->first();

        return view('Admin.System.social', ['config' => $config]);
    }


    public function UpdateSocial(Request $request)
    {
        $fb = $request->fb;
        $tw = $request->tw;
        $yt = $request->yt;
        $wt = $request->wt;
        $how_to = $request->how_to;

        $old = DB::table('app_config')
            ->where('country_id',auth()->user()->current_country)
            ->first();
        if($old){
            DB::table('app_config')
                ->where('country_id',auth()->user()->current_country)
                ->update([
                'fb' => $fb,
                'tw' => $tw,
                'yt' => $yt,
                'wt' => $wt,
                'how_to' => $how_to,
            ]);

            $fb = !empty($fb) ? $fb : 'null';
            $tw = !empty($tw) ? $tw : 'null';
            $yt = !empty($yt) ? $yt : 'null';
            $wt = !empty($wt) ? $wt : 'null';
            //$this->FCM->ChangeSocial($fb, $tw, $yt, $wt);
        }else{

            DB::table('app_config')->insert([
                'fb' => $fb,
                'tw' => $tw,
                'yt' => $yt,
                'wt' => $wt,
                'how_to' => $how_to,
                'country_id' => auth()->user()->current_country
            ]);
        }

        return redirect()->route('app.view.social')->with('success', 'تمت عملية التعديل بنجاح');
        //return redirect()->route('home');
    }


    public function Edit()
    {
        $data = DB::table('app_config')
            ->where('country_id',auth()->user()->current_country)
//            ->where('id', 1)
            ->first();
        if ($data)
            return view('Admin.System.manage_agreement', ['data' => $data]);
        else
            return '404';
    }

    public function Update(Request $request)
    {
        $this->validate($request, [
            'details_ar' => 'required',
            'details_tr' => 'required',
        ], [
            'details_ar.required' => 'يرجى ادخال السياسة بالعربية',
            'details_tr.required' => 'يرجى ادخال السياسة بالتركية',
            'details_en.required' => 'يرجى ادخال السياسة بالانجليزية',
        ]);

        $old = DB::table('app_config')
//            ->where('id', 1)
            ->where('country_id',auth()->user()->current_country)
            ->first();
        if($old){
            DB::table('app_config')
                ->where('country_id',auth()->user()->current_country)
                ->update([
                    'details_ar' => $request->details_ar,
                    'details_tr' => $request->details_tr,
                    'details_en' => $request->details_en,
                ]);
        }


        return redirect()->route('agreement.edit')->with('success', 'تمت عملية الاضافة بنجاح');
    }


    public function ViewCloseApp()
    {
        $config = DB::table('app_config')->where('id', 1)->first();

        return view('Admin.System.close_app', ['data' => $config]);
    }


    public function UpdateCloseApp(Request $request)
    {
        $this->validate($request, [
            'image' => 'nullable|image',
        ], [
            'image.image' => 'يرجى رفع صورة',
        ]);
        $new_image = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $new_image = time() . "." . $request->file('image')->getClientOriginalExtension();
            $destinationPath = public_path('/files');
            $path = $image->move($destinationPath, $new_image);
        }
        if (isset($request->active)) {
            $s = 1;
        } else {
            $s = 0;
        }
        if (!is_null($new_image)) {
            DB::table('app_config')->where('id', 1)->update([
                'close_app' => $s,
                'image' => $new_image,
            ]);
        } else {
            DB::table('app_config')->where('id', 1)->update([
                'close_app' => $s,
            ]);
        }


        $this->FCM->closeApps($s, $new_image, $request->old_image);
        return redirect()->route('app.view.close_app')->with('success', 'تمت عملية التعديل بنجاح');
        //return redirect()->route('home');
    }

    public function testsData()
    {
        $user_info = DB::table('customer_addresses')
            ->select('customer_id', DB::raw('count(*) as total'))
            ->groupBy('customer_id')
            ->having('total', '>', 3)
            ->get();
//        $data =CustomerAddresses::get()->groupBy('customer_id')->select('customer_id', DB::raw('count(*) as name'));
        return $user_info;

    }


    public function telgrame()
    {
        $client = new Client();
        $response = $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
            'form_params' => [
                'text' => urldecode("Order#: " . "1111" . "\n" . "Operation:Add Order" . "\n" . "Service:" . "jjj" . "\n" . "Customer:" . "jij"),
                'chat_id' => '-197236584'
            ]
        ]);

    }

    public function dailyOrderReport()
    {
        $client = new Client();
        $orders = Orders::whereDate('created_at', Carbon::today())->count();
        $ordersTotal = Orders::whereDate('created_at', Carbon::today())->sum('total');
        $ordersTotal = number_format($ordersTotal, 2);
//        dd($ordersTotal);
        try {
            $client->request('POST', 'https://api.telegram.org/bot949902331:AAExkwNPSPNw4VLG8moUpC5wzfobeIGBnx4/sendMessage', [
                'form_params' => [
                    'text' => urldecode("العملية : التقرير اليومي" . "\n" . "عدد الطلبات:" . $orders . "\n" . "اجمالي المبلغ:" . $ordersTotal),
                    'chat_id' => '-197236584'
                ]
            ]);
        } catch (\Exception $exception) {

        }


    }


//     public function addAllOrder(){
//         $this->FCM->addOrder();
//     }
}
