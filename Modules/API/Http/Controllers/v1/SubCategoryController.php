<?php


namespace Modules\API\Http\Controllers\v1;


use App\Country;


use App\Locations;
use App\Repositories\Panel\SubCategoryRepository;
use Illuminate\Support\Facades\Config;

use Illuminate\Support\Facades\Request;
use Modules\API\Http\Resources\CountryResource;
use Modules\API\Repositories\CategoryRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;


/**
 * Class CategoryController
 * @author
 */
class SubCategoryController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var CategoryRepository
     */
    protected $repository = \Modules\API\Repositories\v1\SubCategoryRepository::class;

    /**
     * endpoint's request
     * .
     * @author
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;

    /**
     * get Model's name
     * @return string
     * @author
     */
    public static function getModelName()
    {
        return trans('admin.category');
    }






}
