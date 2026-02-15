<?php


namespace Modules\Admin\Http\Controllers;


use App\Country;
use Illuminate\Http\Request;
use Modules\Admin\Entities\CountryAdminUser;
use Modules\Admin\Entities\CountryUser;
use Modules\Admin\Http\Resources\CountryResource;
use Modules\Admin\Repositories\AdminRepository;
use Modules\Admin\Repositories\AppRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class AdminController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var AdminRepository
     */


    public function __construct()
    {

        parent::__construct();
        switch (request()->get('type')) {
            case 'user' :
                $this->repositoryInstance->setModel(CountryUser::class);
                break;
            default :
                $this->repositoryInstance->setModel(CountryAdminUser::class);
                break;
        }
    }
    protected $repository = AdminRepository::class;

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

    public function changeCountry(Request $request)
    {
        auth_user()->update(['current_country' => $request->country]);
        $country =  new CountryResource(Country::find($request->country));
        return response()->api(SUCCESS_STATUS, trans('lang.country_changed_successfully'),$country);
    }
}

