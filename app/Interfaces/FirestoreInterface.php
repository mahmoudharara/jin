<?php
/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 16/07/2020
 * Time: 7:30 PM
 */

namespace App\Interfaces;


interface FirestoreInterface
{
    /**
     * @author WeSSaM
     * @param array $reference
     * @param array $data
     * @return mixed
     */
    public function newStore($reference = array(['ref' => 'collection', 'path' => 'orders']), $data = array());

    /**
     * @author WeSSaM
     * @param $ref
     * @param array $data
     * @param string $collection
     * @return mixed
     */
    public function store($ref, $data = array(), $collection = 'orders');


    /**
     * @author WeSSaM
     * @param $ref
     * @param array $data
     * @param string $collection
     * @return mixed
     */

    public function update($ref, $data = array(), $collection = 'orders');


    /**
     * @author WeSSaM
     * @param $ref
     * @param string $collection
     * @return mixed
     */
    public function find($ref, $collection = 'orders');


    /**
     * @author WeSSaM
     * @param $ref
     * @param string $collection
     * @return mixed
     */
    public function delete($ref, $collection = 'orders');


    /**
     * @author WeSSaM
     * @param $branchId
     * @param $token
     * @return \Google\Cloud\Firestore\DocumentReference
     */
    public function tokenRef($branchId, $token);
}