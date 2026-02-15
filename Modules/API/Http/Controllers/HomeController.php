<?php

namespace Modules\API\Http\Controllers;

use App\Piece;
use Modules\API\Http\Resources\PieceResource;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\Api\BaseRepository;

class HomeController extends BaseEndpoint
{

    /**
     * endpoint's repo.
     * @author
     * @var BaseRepository
     */
    protected $repository = BaseRepository::class;

    /**
     * endpoint's request
     * .
     * @author
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;


    /**
     * @return mixed
     * @author WeSSaM
     */
    public function index()
    {
        $pieces = Piece::query()->active()->orderBy('position', 'ASC');

        if(request('country_id'))
            $pieces = $pieces->where('country_id' , request('country_id'));

      $pieces = $pieces->get();

        $pieces = PieceResource::collection($pieces);
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $pieces);
    }
}
