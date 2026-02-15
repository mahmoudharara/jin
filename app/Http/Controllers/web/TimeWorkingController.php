<?php

namespace App\Http\Controllers\web;

use App\Repositories\TimeWorking\ITimeWorkingRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use App\TimeWorkingDaily;

class TimeWorkingController extends Controller
{
    //
    public $obj;

    public function __construct(ITimeWorkingRepository $time_working)
    {
        $this->obj = $time_working;
    }

    public function index()
    {
        $data = $this->obj->index();
        return view('Admin.TimeWorking.view', ['data' => $data]);
    }

    public function show($id)
    {
        $data = $this->obj->show($id);
        return view('Admin.TimeWorking.edit', ['data' => $data[0]]);
    }

    public function validateRequest(Request $request)
    {
        $this->validate($request, [
            'time_from' => 'required',
            'time_to' => 'required',
        ], [
            'time_from.required' => 'يرجى ادخال الوقت من',
            'time_to.required' => 'يرجى ادخال الوقت إلى',

        ]);
    }


    public function insert(Request $request)
    {
        $this->validateRequest($request);

        $this->obj->store($request);

        return redirect()->route('time_working.view')->with('success', 'تمت عملية الاضافة بنجاح');

    }

    public function update(Request $request, $id)
    {
        $this->validateRequest($request);

        $this->obj->update($request, $id);

        return redirect()->route('time_working.view')->with('success', 'تمت عملية التعديل بنجاح');

    }


    public function activation(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:working_time,id',
            'active' => 'required',
        ]);

        if ($request->active == 1) {
            return $this->obj->activation($request->id, 0);
        } else {
            return $this->obj->activation($request->id, 1);
        }

    }

    public function activation_all(Request $request)
    {
        $ids = $request->input('ids');
        foreach ($ids as $id) {
            $this->obj->activation($id, $request->type);
        }
        return 1;
    }

    public function delete(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:working_time,id',
        ]);
        $this->obj->delete($request->id);
    }


    public function delete_all(Request $request)
    {
        $ids = $request->input('ids');
        $this->obj->deleteSelected($ids);
        return 1;
    }

    public function Sorted(Request $request)
    {
        $arr = array();
        for ($i = 0; $i < count($request->page_id_array); $i++) {
            $res = DB::table('working_time')->where('id', $request->page_id_array[$i])->update([
                'ordered' => $i
            ]);
            $arr[] = [
                'id' => $request->page_id_array[$i],
                'ordered' => $i
            ];
        }

        return response()->json($arr, 200);
    }

    public function timeWorkingDailyView($id)
    {
//        $data = TimeWorkingDaily::where('country_id',auth()->user()->current_country)->OrderBy('ordered', 'asc')->get();
//        $dataFirst = TimeWorkingDaily::where('country_id',auth()->user()->current_country)->OrderBy('ordered', 'asc')->first();
//        $dataLast = TimeWorkingDaily::where('country_id',auth()->user()->current_country)->OrderBy('ordered', 'desc')->first();
//
        $data = TimeWorkingDaily::where('country_id',$id)->OrderBy('ordered', 'asc')->get();
        $dataFirst = TimeWorkingDaily::where('country_id',$id)->OrderBy('ordered', 'asc')->first();
        $dataLast = TimeWorkingDaily::where('country_id',$id)->OrderBy('ordered', 'desc')->first();

        return view('Admin.TimeWorkingDaily.view', [
            'data' => $data,
            'dataFirst' => $dataFirst,
            'dataLast' => $dataLast,
            'id' => $id
            ]);
    }

    public function timeWorkingDailyUpdate(Request $request , $id)
    {


        if ($request->time_from < $request->time_to) {
            $this->validate($request, [
                'time_from' => 'required',
                'time_to' => 'required',
                'increment' => 'required',
            ], [
                'time_from.required' => 'يرجى ادخال الوقت من',
                'time_to.required' => 'يرجى ادخال الوقت إلى',
                'increment.required' => 'يرجى ادخال مقدار زيادة الوقت',

            ]);
            //TimeWorkingDaily::where('country_id',auth()->user()->current_country)->whereIn('active', [0, 1])->delete();
            TimeWorkingDaily::where('country_id',$id)->whereIn('active', [0, 1])->delete();
            $date = $request->time_from;
            $i = 0;

            while (strtotime($request->time_to) - strtotime($date) > 0) {

                $dateBefore = $date;
                $date = Carbon::parse($date)->addHour($request->increment)->format('H:00');
//                 dd(strtotime($request->time_to)  - strtotime($date));
                $obj = new TimeWorkingDaily;
                //$obj->country_id = auth()->user()->current_country;
                $obj->country_id = $id;
                $obj->time_from = $dateBefore;
                $obj->time_to = $date;
                $obj->active = 1;
                $obj->ordered = $i;
                $obj->save();

                if ($i > 24) {
                    break;
                }
                $i++;
            }
            return redirect()->route('timeWorkingDailyView',$id)->with('success', 'تم اعادة ضبط الاوقات بنجاح ');


        } else {
            return redirect()->route('timeWorkingDailyView')->with('error', 'الرجاء ادخال وقت البداية اقل من وقت النهاية ');
        }

    }

    public function activationDaily(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:working_time_daily,id',
            'active' => 'required',
        ]);

        if ($request->active == 1) {
            return $this->obj->activationDaily($request->id, 0);
        } else {
            return $this->obj->activationDaily($request->id, 1);
        }

    }

    public function updateType(Request $request)
    {
        $this->validate($request, [
            'id' => 'required|exists:working_time_daily,id',
            'type' => 'required',
        ]);
        return $this->obj->updateType($request->id, $request->type);


    }


}
