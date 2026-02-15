<?php

namespace Modules\Admin\Http\Controllers;


use App\Country;
use Illuminate\Http\Request;
use Modules\Admin\Http\Requests\CountryRequest;
use Modules\Admin\Repositories\CountryRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\FirestoreRepository;

class CountryController extends BaseEndpoint
{

    private $firestoreRepository;

    /**
     * AppController constructor.
     * @param FirestoreRepository $firestoreRepository
     * @author WeSSaM
     */
    public function __construct(FirestoreRepository $firestoreRepository)
    {
        $this->firestoreRepository = $firestoreRepository;
        parent::__construct();
    }

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var CountryRepository
     */
    protected $repository = CountryRepository::class;

    /**
     * endpoint's model
     * .
     * @author WeSSaM
     * @var Country
     */
    protected $model = Country::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = CountryRequest::class;

    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.country');
    }

    /**
     * @param $model
     * @param Request $request
     * @return mixed
     * @throws \Google\Cloud\Core\Exception\NotFoundException
     */
    public function saving($model, Request $request)
    {

//        $this->firestoreRepository->set("apps/$model->app_id/countries/$model->id", $model->toArray());

        $array = $model->toArray();
//        dd($array);
        $array['close_data'] = json_encode(json_decode($array['close_data']));
        $array['notification_text'] =null;
//        unset($array['close_data']);
        $this->firestoreRepository->set("apps/$model->app_id/countries/$model->id", $array);

        return parent::saving($this->repositoryInstance->sync($model, $request), $request);
    }
}
