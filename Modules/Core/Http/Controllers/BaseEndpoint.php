<?php


namespace Modules\Core\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BaseEndpoint extends Controller
{
    /**
     * endpoint's repo.
     * @author WeSSaM
     */
    protected $repository;
    /**
     * endpoint's request.
     * @author WeSSaM
     */
    protected $request;

    /**
     * endpoint's $repository instance.
     * @author WeSSaM
     */
    protected $repositoryInstance;

    /**
     * endpoint's $orderingAttribute.
     * @author WeSSaM
     */
    public $orderingAttribute = "ordered";

    /**
     * BaseEndpoint constructor.
     */
    public function __construct()
    {
        $this->repositoryInstance = app()->make($this->repository);
        return parent::__construct();
    }

    /**
     * fetch all resources
     *
     * @return mixed
     * @author WeSSaM
     */
    public function index()
    {
        $model = $this->__getRepository()->all();

        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), $model, $this->indexAdditionalData());
    }

    /**
     * fetch resource by id
     *
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function show($id)
    {

        $model = $this->__getRepository()->find($id);

        $resource = $this->__getRepository()->getResource();
        return response()->api(SUCCESS_STATUS, trans('lang.fetched_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForEdit(request()), $this->showAdditionalData());
    }

    /**
     * store new resource
     *
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function store(Request $request)
    {
        $request->validate($this->__getRequest()->rules(), $this->__getRequest()->messages());
        $model = $this->created($this->__getRepository()->store($request), $request);

        $resource = $this->__getRepository()->getResource();
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForFind($request));
    }

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     */
    public function update(Request $request, $id)
    {
        $request->validate($this->__getRequest()->rules(), $this->__getRequest()->messages());
        $model = $this->updated($this->__getRepository()->update($request, $id), $request);
        $resource = $this->__getRepository()->getResource();
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForEdit($request));
    }

    /**
     * update the status of resource
     *
     * @options: Active = 1, Inactive = 0
     * @param Request $request
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function updateStatus(Request $request, $id)
    {
        $model = $this->__getRepository()->updateStatus($request, $id);
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]), $model);
    }

    /**
     * fetch resource by id
     *
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function delete($id)
    {
        $model = $this->__getRepository()->delete($id);
        return response()->api(SUCCESS_STATUS, trans('lang.deleted_successfully', ['attribute' => static::getModelName()]), $model);
    }

    /**
     * fetch resource by id
     *
     * @param $id
     * @return mixed
     * @author WeSSaM
     */
    public function destroy($id)
    {
        $model = $this->__getRepository()->delete($id);
        return response()->api(SUCCESS_STATUS, trans('lang.deleted_successfully', ['attribute' => static::getModelName()]), $model);
    }

    /**
     * delete group
     *
     * @param Request $request
     * @return mixed
     * @author WeSSaM
     */
    public function deleteGroup(Request $request)
    {
        $model = $this->__getRepository()->deleteGroup($request);
        return response()->api(SUCCESS_STATUS, trans('lang.deleted_successfully', ['attribute' => static::getModelName()]), $model);
    }

    /**
     * return new instance from repository
     * @return mixed
     * @author WeSSaM
     */
    protected function __getRepository()
    {
        return $this->repositoryInstance;
    }

    /**
     * return new instance from request
     * @return mixed
     * @author WeSSaM
     */
    public function __getRequest()
    {
        return new $this->request;
    }

    /**
     * get Model's name for messages
     * @return string
     * @author WeSSaM
     */
    static function getModelName()
    {
        return trans('lang.resource');
    }

    /**
     * if method is not existed in the current endpoint
     * map, redirect it to its repository
     *
     * @param string $method
     * @param array $parameters
     * @author WeSSaM
     * @return mixed
     */
    public function __call($method, $parameters)
    {
        $model = $this->__getRepository()->{$method}(request(), ...$parameters);
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), $model);
    }

    /**
     * @param $model
     * @param Request $request
     * @return mixed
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
     */
    public function saving($model, Request $request)
    {
        // TODO: Implement updated() method.
        return $model;
    }

    /**
     * reorder items
     * check if list exist in $request and elements count greater than zero
     * else will throw exception
     *
     * @param Request $request
     * @return mixed
     * @throws \Exception
     * @author WeSSaM
     */
    public function order(Request $request)
    {
        if (!(isset($request->list) && count($request->list) > 0))
            throw new \Exception(trans('lang.empty_list'));

        collect($request->list)->map(function ($item, $index) {
            $this->repositoryInstance->getQuery()->where('id', $item['id'])->update([$this->orderingAttribute => $index]);
        });
        return response()->api(SUCCESS_STATUS, trans('lang.updated_successfully', ['attribute' => static::getModelName()]));
    }


    /**
     * append extra data to index json response
     * default is empty array
     * You can overwrite this function in child controller
     *
     * @param array $data
     * @return array
     * @author WeSSaM
     */
    public function indexAdditionalData($data = [])
    {
        return $data;
    }

    /**
     * append extra data to show json response
     * default is empty array
     * You can overwrite this function in child controller
     *
     * @param array $data
     * @return array
     * @author WeSSaM
     */
    public function showAdditionalData($data = [])
    {
        return $data;
    }

}
