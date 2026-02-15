<?php


namespace Modules\Interfaces;


use Illuminate\Http\Request;

interface BaseInterface
{
    /**
     * get specific resources' columns
     *
     * @param array $cols
     * @return mixed
     * @author
     */
    public function get($cols = ['*']);

    /**
     * get single resource according to
     * the given id
     *
     * @param $id
     * @return mixed
     * @author
     */
    public function find($id);

    /**
     * get all resources
     *
     * @param null $q
     * @return mixed
     * @author
     */
    public function all($q = null);

    /**
     * delete resource according
     * to the given id
     *
     * @param $id
     * @return mixed
     *
     * @author
     */
    public function delete($id);

    /**
     * create new resource
     *
     * @param Request $request
     * @return mixed
     *
     * @author
     */
    public function store(Request $request);

    /**
     * update resource
     *
     * @param Request $request
     * @param $id
     * @return mixed
     *
     * @author
     */
    public function update(Request $request, $id);
}
