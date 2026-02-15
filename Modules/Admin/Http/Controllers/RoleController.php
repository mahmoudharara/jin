<?php

namespace Modules\Admin\Http\Controllers;



use App\Role;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\RoleRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class RoleController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var RoleRepository
     */
    protected $repository = RoleRepository::class;


    /**
     * endpoint's $model.
     * @author WeSSaM
     * @var Role
     */
    protected $model = Role::class;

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
        return trans('admin.role');
    }


}
