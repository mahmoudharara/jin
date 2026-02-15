<?php

namespace Modules\API\Repositories;


use App\Category;
//use Illuminate\Http\Request;

use App\Customer;
use App\CustomerAddresses;
use App\Locations;

use App\LocationsWorkTime;
use App\TimeWorkingDaily;
use Modules\API\Http\Resources\CustomerResource;
use Modules\API\Http\Resources\LocationResource;
use Modules\API\Http\Resources\WorkingTimeResource;
use Modules\Core\Repositories\Api\BaseRepository;

class CustomerRepository extends BaseRepository
{
    /**
     * repo. items
     * @author
     * @var string
     */
    public $model = Customer::class;
    /**
     * repo. resource
     * @author
     * @var string
     */
    public $resource = CustomerResource::class;






}
