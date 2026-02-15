<?php


namespace Modules\API\Http\Controllers;


use App\Country;


use App\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Config;
use Modules\API\Http\Resources\CountryResource;
use Modules\API\Repositories\CountryRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Repositories\Api\BaseRepository;


/**
 * Class ConfigController
 * @author
 */
class ConfigController extends BaseEndpoint
{

    protected $repository;
    /**
     * @var CountryRepository
     */
    private $countryRepository;

    /**
     * @author
     * ConfigController constructor.
     * @param BaseRepository $repository
     */
    public function __construct( BaseRepository  $repository)
    {
        $this->repository = $repository;
        $this->countryRepository = new CountryRepository();
    }

    /**
     * fetch all countries
     *
     * @return mixed
     * @throws \Exception
     * @author
     */
    public function getCountries()
    {

        $model =  $this->countryRepository->get();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully'), $model);
    }



   public function getCountryConfig($id ,Request $request)
    {
        $model =  $this->repository->setModel(Country::class)->find($id);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully'),(new CountryResource($model))->toArray($request));
    }




}
