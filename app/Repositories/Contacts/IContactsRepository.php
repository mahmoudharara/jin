<?php
namespace App\Repositories\Contacts;

interface IContactsRepository {

    public function index();

    public function store($request);

    public function update($request,$id);

    public function delete($id);

    public function show($id);

    public function showMessageFromCustomer($customer_id);

    public function newMessage();
}
