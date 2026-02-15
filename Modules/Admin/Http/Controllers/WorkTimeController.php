<?php

namespace Modules\Admin\Http\Controllers;


use App\TimeWorkingDaily;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\CategoryRepository;
use Modules\Admin\Repositories\WorkTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class WorkTimeController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var CategoryRepository
     */
    protected $repository = WorkTimeRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.work_time');
    }

    /**
     * @param $id
     * @param Request $request
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function updateDaily($id, Request $request)
    {
//        dd( (new BaseRepository)->setModel(TimeWorkingDaily::class) );
//        dd(TimeWorkingDaily::find($id));
        $resource = TimeWorkingDaily::find($id);
        if (!isset($resource))
            throw new ModelNotFoundException;
        $resource->update(['type' => $request->type]);
//        $resource = (new BaseRepository)->setModel(TimeWorkingDaily::class)->update($request, $id);
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), $resource);
    }


    /**
     * @param $id
     * @param Request $request
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function updateTimeStatus($id, Request $request)
    {
        $resource = TimeWorkingDaily::find($id);
        if (!isset($resource))
            throw new ModelNotFoundException;
        $resource->update(['active' => (int)$request->active]);
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), $resource);
    }

    public function workingTimes()
    {
        $data = array(
            [
                'name' => 'today_delivery',
                'key' => 'today',
                'children' => TimeWorkingDaily::where('country_id', auth_user()->current_country)
                    ->where('active', 1)->OrderBy('ordered', 'asc')->whereIn('type', ['1', '3'])->get()
            ],
            [
                'name' => 'tomorrow_delivery',
                'key' => 'tomorrow',
                'children' => TimeWorkingDaily::
                where('country_id', auth_user()->current_country)
                    ->where('active', 1)->OrderBy('ordered', 'asc')->whereIn('type', ['2', '3'])->get()
            ]
        );

        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), $data);

    }

}
