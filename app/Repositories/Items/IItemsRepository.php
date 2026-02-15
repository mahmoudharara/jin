<?php
namespace App\Repositories\Items;

interface IItemsRepository {

    public function index1($active);
    public function index();
    public function market($category_id);
    public function market2($category_id);
    public function market3($category_id,$s_type);

    public function store($request);

    public function update($request,$id);

    public function delete($id);

    public function show($id);

    public function activation($id,$type);

    public function deleteSelected($ids);
}
