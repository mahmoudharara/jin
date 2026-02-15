<?php
namespace App\Repositories\TimeWorking;

use App\TimeWorking;
use App\TimeWorkingDaily;
use Illuminate\Support\Facades\Auth;

class TimeWorkingRepository implements ITimeWorkingRepository {

    public function index()
    {
        // TODO: Implement index() method.

        return TimeWorking::OrderBy('ordered','asc')->get();
    }

    public function store($request)
    {
        // TODO: Implement store() method.
        $obj = new TimeWorking();
        $obj->time_from = $request->time_from;
        $obj->time_to = $request->time_to;
        $obj->active = $request->active;
        $obj->save();

        return $obj;
    }

    public function update($request,$id)
    {
        // TODO: Implement update() method.
        $obj = TimeWorking::find($id);
        $obj->time_from = $request->time_from;
        $obj->time_to = $request->time_to;
        $obj->active = $request->active;
        $obj->save();
        return $obj;
    }

    public function delete($id)
    {
        // TODO: Implement delete() method.

        TimeWorking::where('id','=',$id)->delete();
    }

    public function deleteSelected($id)
    {
        // TODO: Implement delete() method.

        TimeWorking::whereIn('id',$id)->delete();
    }

    public function show($id)
    {
        return TimeWorking::where('id','=',$id)->get();
    }



    public function activation($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = TimeWorking::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = TimeWorking::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }
    public function activationDaily($id,$type)
    {
        // TODO: Implement update() method.
        if($type == 1){
            $obj = TimeWorkingDaily::find($id);
            $obj->active = 1;
            $obj->save();
            return 1;
        }else{
            $obj = TimeWorkingDaily::find($id);
            $obj->active = 0;
            $obj->save();
            return 0;
        }

    }
    public function updateType($id,$type)
    {
        $obj = TimeWorkingDaily::find($id);
        $obj->type = $type;
        $obj->save();
        return 1;

    }
}
