<?php
namespace App\Repositories\Customer;

interface ICustomerRepository {

    public function index();

    public function store($request);

    public function update($request);
    
    public function updateName($request,$id);

    public function delete($id);

    public function show($id);

    public function activation($id,$type);

    public function deleteSelected($ids);
}