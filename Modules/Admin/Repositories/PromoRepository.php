<?php

namespace Modules\Admin\Repositories;



use App\Promo;
use Illuminate\Http\Request;

use Modules\Admin\Http\Resources\PromoResource;
use Modules\Core\Http\Resources\BaseResource;
use Modules\Core\Repositories\Api\BaseRepository;

class PromoRepository extends BaseRepository
{
    /**
     * repo. items
     * @author WeSSaM
     * @var string
     */
    public $model = Promo::class;
    /**
     * repo. resource
     * @author WeSSaM
     * @var string
     */
    public $resource = PromoResource::class;





}
