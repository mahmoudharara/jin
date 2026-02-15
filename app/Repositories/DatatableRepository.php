<?php
/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 01/06/2020
 * Time: 1:15 AM
 */

namespace App\Repositories;


class DatatableRepository
{

    protected $model;

    /**
     * DatatableRepository constructor.
     * @param $model
     * @author WeSSaM
     */
    public function __construct($model)
    {
        $this->$model = $model;
    }

    /**
     * @author WeSSaM
     * @return array
     */
    public function datatableParams()
    {
        $pagination = request()->get('pagination');
        $query = request()->get('query');
        if ($pagination['perpage'] == -1 || $pagination['perpage'] == null)
            $pagination['perpage'] = 10;
        return array_merge($pagination, ['skip' => $pagination['perpage'] * ($pagination['page'] - 1), 'query' => $query]);
    }

}