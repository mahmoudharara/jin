<?php


namespace Modules\Admin\Http\Controllers;


use App\AppConfig;
use App\Places;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;

class ConfigController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var BaseRepository
     */
    protected $repository = BaseRepository::class;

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
        return trans('admin.app');
    }

    /**
     * fetch Config data according to current country for auth user
     *
     * @return mixed
     * @author WeSSaM
     */
    public function fetchConfig()
    {
        $configApp = AppConfig::where('country_id', auth_user()->current_country)->first();
        if (!isset($configApp))
            throw  new ModelNotFoundException(trans('admin.app_not_fount'), RESOURCE_NOT_FOUND);

        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => trans('admin.config')]), $configApp);
    }

    /**
     * update app usage policy
     *
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function updateConfig(Request $request)
    {
        $configApp = AppConfig::where('country_id', auth_user()->current_country)->first();
        if (!isset($configApp))
            throw  new ModelNotFoundException(trans('admin.app_not_fount'), RESOURCE_NOT_FOUND);

        $configApp->update($request->all());
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => trans('admin.config')]));
    }

    public function fetchPlaces(Request $request)
    {
        $places = Places::query()->select(['id', 'name_ar', 'name_en', 'name_tr'])->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => trans('admin.config')]), $places);
    }
}

