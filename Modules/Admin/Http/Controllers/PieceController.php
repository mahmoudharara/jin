<?php


namespace Modules\Admin\Http\Controllers;


use Modules\Admin\Http\Requests\PieceRequest;
use Modules\Admin\Repositories\PieceRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;

class PieceController extends BaseEndpoint
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var PieceRepository
     */
    protected $repository = PieceRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = PieceRequest::class;

    /**
     * endpoint's $orderingAttribute.
     * @author WeSSaM
     */
    public $orderingAttribute = "position";


    /**
     * get Model's name
     * @return string
     * @author WeSSaM
     */
    public static function getModelName()
    {
        return trans('admin.piece');
    }


}

