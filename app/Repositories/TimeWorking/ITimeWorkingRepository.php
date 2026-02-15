<?php
namespace App\Repositories\TimeWorking;

interface ITimeWorkingRepository {

    public function index();

    public function store($request);

    public function update($request,$id);

    public function delete($id);

    public function show($id);

    public function activation($id,$type);

    public function deleteSelected($ids);
}