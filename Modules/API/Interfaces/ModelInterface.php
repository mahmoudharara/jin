<?php


namespace Modules\Interfaces;


use Illuminate\Http\Request;

interface ModelInterface
{

    /**
     * @author
     * @param Request $request
     * @return mixed
     */
    public function store(Request $request);


    /**
     * @author
     * @param Request $request
     * @param mixed ...$args
     * @return mixed
     */
    public function update(Request $request, ...$args);


    /**
     * @author
     * @param $id
     * @return mixed
     */
    public function find($id);

    /**
     * @author
     * @param $id
     * @return mixed
     */
    public function delete($id);

    /**
     * @author
     * @param Request $request
     * @return mixed
     */
    public function data(Request $request);

}
