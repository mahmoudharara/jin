<?php


namespace Modules\Core\Repositories\Api;


use App\Logic\ImageRepository;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Modules\Core\Http\Resources\BaseResource;
use Modules\Core\Interfaces\BaseInterface;
use Modules\Core\Repositories\FirestoreRepository;

class BaseRepository extends GeneralRepository implements BaseInterface
{

    public $firestoreRepository;

    /**
     * BaseRepository constructor.
     * @param FirestoreRepository $firestoreRepository
     * @author WeSSaM
     */
//    public function __construct(FirestoreRepository $firestoreRepository = null)
//    {
//        $this->firestoreRepository = $firestoreRepository;
//        parent::__construct();
//    }

    /**
     * repo. model
     * @author WeSSaM
     * @var
     */
    public $model;

    /**
     * repo. model
     * @author WeSSaM
     * @var
     */
    public $resource = BaseResource::class;
    /**
     * relation returned with every fetch query
     * @author WeSSaM
     * @var array
     */
    public $with = [];
    /**
     * relation returned just with  ( find ) query
     * @author WeSSaM
     * @var array
     */
    public $findWith = [];
    /**
     * relation returned just with  ( all ) query
     * @author WeSSaM
     * @var array
     */
    public $allWith = [];

    /**
     * activation key
     *
     *
     * @author WeSSaM
     * @var array
     */
    public $status = "active";

    /**
     * table's columns used to order lists
     * @author WeSSaM
     */
    const ORDERED_COLUMN = 'created_at';
    /**
     * order's direction
     * @author WeSSaM
     */
    const ORDER = 'desc';

    /**
     * get specific resources' columns
     *
     * @param array $cols
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function get($cols = ['*'])
    {

        return $this->getResource()::collection($this->getQuery()->orderBy($this->__orderBy(), $this->__sortBy())->get($cols));
    }

    /**
     * get single resource according to
     * the given id
     *
     * @param $id
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function find($id)
    {

        return $this->getQuery()->with($this->getFindWith())->find($id);
    }

    /**
     * take $limit no from query
     * this function accepts callback function for query customizing
     * default $function is null
     *
     *
     * @param int $limit
     * @param  $function
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function take($limit = 10, $function = null)
    {
        if (isset($function))
            return call_user_func($function, $this->getQuery());

        return $this->getQuery()->orderBy($this->__orderBy(), $this->__sortBy())->take($limit)->get();
    }


    /**
     * take $limit no from query
     * this function accepts callback function for query customizing
     * default $function is null
     * result will passes through repo.'s resource
     *
     *
     * @param int $limit
     * @param $function
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function takeWithResource($limit = 10, $function = null)
    {
        return $this->getResource()::collection($this->take($limit, $function));
    }


    /**
     * get all resources
     *
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function all()
    {
        $resourceModel = get_resource_name($this->model);
        if (request()->has($resourceModel . '_page') && request()->get($resourceModel . '_page') != null)
            request()->request->set('page', request()->get($resourceModel . '_page'));
        $query = $this->getQuery()->with($this->getAllWith())->orderBy($this->__orderBy(), $this->__sortBy());
        $collection = collect();
        if (request()->has('no_pagination'))
            return $this->getResource()::collection($query->get());
        $per_page = request()->has('per_page') ? request()->get('per_page') : DEFAULT_PAGINATION;
        $result = $query->paginate($per_page);
        $resourceResult = $this->getResource()::collection($result->getCollection());
        $result->setCollection(collect($resourceResult));
        return $result;
    }

    /**
     * delete resource according
     * to the given id
     *
     * @param $id
     * @return mixed
     *
     * @author WeSSaM
     */
    public function delete($id)
    {
        $model = $this->model::findOrFail($id);
//        $model->delete($id);
        $model->delete();
        return $model;
    }

    /**
     * delete resource according
     * to the given id
     *
     * @param Request $request
     * @return mixed
     *
     * @author WeSSaM
     */
    public function deleteGroup(Request $request)
    {
        $model = $this->model::whereIn('id', $request->selected)->delete();
        return $model;
    }

    /**
     * create new resource
     *
     * @param Request $request
     * @return mixed
     *
     * @author WeSSaM
     */
    public function store(Request $request)
    {

        return $this->created($this->__getModel()->create($this->getAttributes($request)), $request);
    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     *
     * @throws \Exception
     * @author WeSSaM
     */
    public function update(Request $request, $id)
    {
        $model = $this->getQuery()->findOrFail($id);
        $model->fill($this->getAttributes($request, $model));
         $model->update();



        return $this->updated($model->refresh(), $request);
    }

    /**
     * get find with relations
     * @return array
     * @author WeSSaM
     */
    public function getFindWith()
    {
        return array_merge($this->with, $this->findWith);
    }

    /**
     * get find with relations
     * @return array
     * @author WeSSaM
     */
    public function getAllWith()
    {
        return array_merge($this->with, $this->allWith);
    }

    /**
     * you can shape the given attributes of request
     * as you want here by overriding this method
     *
     * @param Request $request
     * @return array
     * @author WeSSaM
     */
    protected function getAttributes(Request $request, $model = null)
    {
        $data = $this->__serializeAttributes($request->all());
        $data['user_id'] = auth_user()->id ?? 0;
        $data['country_id'] = auth_user()->current_country ?? 0;

        return array_merge($data, $this->parseTranslatedAttributes($request, $model));
    }

    /**
     * get translated attributes based on current model
     * if not exist will return empty array
     *
     * @return array
     * @author WeSSaM
     */
    public function getTranslatedAttributes()
    {
        return isset($this->model::$translatedAttributes) ? $this->model::$translatedAttributes : [];
    }

    /**
     * prepare translated attributes for saving
     *
     * @param Request $request
     * @param null $model
     * @return array
     * @author WeSSaM
     */
    public function parseTranslatedAttributes(Request $request, $model = null)
    {
        $data = [];
        foreach ($this->getTranslatedAttributes() as $translatedAttribute) {
            $value = [];
            foreach (locales() as $locale => $language) {
                if ($request->get($translatedAttribute . '_' . $locale))
                    $value[$locale] = $request->get($translatedAttribute . '_' . $locale)??null;
//                else if (isset($model)) {
//                    $value[$locale] = null;
//                }
            }


//            if ($value && is_object($value))
//                $data[$translatedAttribute] = ($value);

            if ($value)
                $data[$translatedAttribute] = ($value);
        }
//        dd($data);
        return $data;
    }

    /**
     * get model class for this repo
     *
     * @return mixed
     * @author WeSSaM
     */
    public function getModel()
    {
        return $this->model;
    }

    /**
     * set new model for this repo's instance
     *
     * @param mixed $model
     * @return BaseRepository
     * @author WeSSaM
     */
    public function setModel($model): BaseRepository
    {
        $this->model = $model;
        return $this;
    }


    /**
     * get data after applying resource changes
     * @param $resource
     * @param $data
     * @return mixed
     * @author WeSSaM
     */
    protected function getCollection($resource, $data)
    {
        if (!($data instanceof LengthAwarePaginator))
            return $resource::collection($data);
        $collection = $data->getCollection();
        $data->setCollection($resource::collection($collection)->collect());
        return $data;
    }

    /**
     * get model's resource
     * @return String
     * @author WeSSaM
     */
    public function getResource()
    {
        return $this->resource;
    }

    /**
     * returns the original source of data
     * @param $id
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    function findOrFail($id)
    {
        return $this->getQuery()->findOrFail($id);
    }

    /**
     * update the status of resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function updateStatus(Request $request, $id)
    {
        $statusAttribute = $this->status;
//        $request->validate(["$statusAttribute" => "required|boolean"]);
        $model = $this->model::findOrFail($id);//$this->find($id);
        $model->$statusAttribute = (int)$request->input("$statusAttribute");
        $model->update();
        return $model->refresh();
    }

    /**
     * update the default of resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function changeDefault(Request $request, $id)
    {
        $request->validate(['is_default' => "required|boolean"]);
        $model = $this->model::findOrFail($id);//$this->find($id);
        $model->is_default = $request->input('is_default');
        $model->update();
        return $model->refresh();
    }

    /**
     * serialize attributes to be saved safely
     * @param $data
     * @return array
     * @author WeSSaM
     */
    function __serializeAttributes($data)
    {
        $data = collect($data);
        return $data->map(function ($item) {
            if (gettype($item) == 'array' && array_key_exists('id', $item)) {
                return $item['id'];
            }
            return $item;
        })->toArray();
    }

    /**
     * upload file from base64 to server storage
     *
     * @param $image
     * @return array
     * @author WeSSaM
     */
    public function uploadFromBase64($image)
    {
        return (new ImageRepository)->uploadBase64($image);
    }


    /**
     * upload multi language image based on system locales
     * return json encoded string for saving
     *
     * @param $attribute
     * @param Request $request
     * @return false|string
     */
    public function saveMultiLanguageImage($attribute, Request $request)
    {
        $collection = collect(current_system_languages())->map(function ($language, $locale) use ($request, $attribute) {
            $attribute = $attribute . "_" . $locale;
            return isset($request->$attribute) && strlen($request->$attribute) > 40 ? $this->uploadFromBase64($request->$attribute)['file_name'] : "";
        });
        return json_encode($collection->toArray());
    }

    /**
     * check if request has order key
     * if exist will return new key
     * else default value
     *
     * @return array|Request|string
     * @author WeSSaM
     */
    public function __orderBy()
    {
        return request()->has('order_by') ? request('order_by') : self::ORDERED_COLUMN;
    }

    /**
     * sort by asc or desc based on request
     * default is desc
     *
     * @return string
     * @author WeSSaM
     */
    public function __sortBy()
    {
        return request()->has('sort_by') ? request('sort_by') : self::ORDER;
    }

    /**
     * check if country id exists in model
     * if exist returned query filtered by auth user country
     *
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function getQuery()
    {
        $q = parent::getQuery();
        if (isset(auth_user()->current_country) && in_array('country_id', (new $this->model)->getFillable()))
            $q = $q->where('country_id', auth_user()->current_country);


        return $q;
    }


    /**
     * @param $model
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function created($model, Request $request)
    {
        // TODO: Implement created() method.
        return $this->saving($model, $request);
    }

    /**
     * @param $model
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function updated($model, Request $request)
    {
        // TODO: Implement updated() method.
        return $this->saving($model, $request);
    }

    /**
     * @param $model
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function saving($model, Request $request)
    {
        // TODO: Implement updated() method.
        return $model;
    }

    /**
     * @param mixed $resource
     * @return
     */
    public function setResource($resource)
    {
        $this->resource = $resource;
        return $this;
    }
}
