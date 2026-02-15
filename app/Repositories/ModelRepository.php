<?php
/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 28/05/2020
 * Time: 11:45 PM
 */

namespace App\Repositories;


use App\Exceptions\ModelDeleteException;
use App\Exceptions\ModelSavingException;
use App\Interfaces\ModelInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ModelRepository implements ModelInterface
{

    protected $model = Model::class;


    /**
     * @author WeSSaM
     * @param Request $request
     * @return mixed
     * @throws ModelSavingException
     */
    public function store(Request $request)
    {
        $model = $this->model::create($this->data($request));
        if (isset($model)) {
//            if (method_exists($model, 'createTranslation'))
//                $model->createTranslation($request);
            return $model;
        }
        throw new ModelSavingException(__('lang.model_saving_error', $this->model), 200);
    }

    /**
     * @author WeSSaM
     * @param Request $request
     * @param mixed ...$args
     * @return mixed
     * @throws ModelSavingException
     */
    public function update(Request $request, ...$args)
    {
        $model = $this->find(@$args[0]);
        if ($model->update($this->data($request)))
            return $model;

        throw new ModelSavingException(__('lang.model_saving_error'), 200);
    }

    /**
     * find resource
     *
     * @param $id
     * @param array $with
     * @return mixed
     * @author WeSSaM
     */
    public function find($id, $with = [])
    {
        $model = $this->model::query()->with($with)->find($id);
        if (isset($model))
            return $model;
        throw new ModelNotFoundException(__('lang.model_not_found', $this->model));
    }

    /**
     * @author WeSSaM
     * @param $id
     * @return mixed
     * @throws ModelDeleteException
     */
    public function delete($id)
    {
        $model = $this->model::find($id);
        if (!isset($model))
            throw new ModelNotFoundException(__('lang.model_not_found', $this->model));

        if ($model->delete())
            return true;

        throw new ModelDeleteException(__('lang.model_not_found', $this->model));
    }

    /**
     * @author WeSSaM
     * @param Request $request
     * @return mixed
     */
    public function data(Request $request)
    {
        return $request->only((new $this->model)->getFillable());
    }


    /**
     * returns new query from model
     *
     * @author WeSSaM
     * @return mixed
     */
    public function query()
    {
        return $this->model::query();
    }


    /**
     * @author WeSSaM
     * @return string
     */
    public function getModel(): string
    {
        return $this->model;
    }

    /**
     * @author WeSSaM
     * @param string $model
     * @return ModelRepository
     */
    public function setModel(string $model)
    {
        $this->model = $model;
        return $this;
    }


}
