<?php
/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 16/07/2020
 * Time: 7:29 PM
 */

namespace App\Repositories;


use App\Interfaces\FirestoreInterface;
use Google\Cloud\Firestore\FirestoreClient;

class FirestoreRepository implements FirestoreInterface
{

    public $firestore;

    /**
     * FirestoreRepository constructor.
     * @param FirestoreClient $firestoreClient
     */
    public function __construct(FirestoreClient $firestoreClient)
    {
        $this->firestore = $firestoreClient;
    }

    /**
     * @author WeSSaM
     * @param $ref
     * @param array $data
     * @param string $collection
     * @return mixed
     */
    public function store($ref, $data = array(), $collection = 'orders')
    {
        return $this->firestore->collection($collection)->document($ref)->create($data);
    }

    /**
     * @author WeSSaM
     * @param array $reference
     * @param array $data
     * @return mixed
     */
    public function newStore($reference = array(['ref' => 'collection', 'path' => 'orders']), $data = array())
    {
        $ref = $this->firestore->collection('branches')->document('4')->collection('orders')->document('4343')->create($data);
//        foreach ($reference as $item) {
//            if ($item['ref'] == 'collection')
//                $ref->collection($item['path']);
//
//            if ($item['ref'] == 'document')
//                $ref->document($item['path']);
//        }
        return $ref;
//       return $ref->create($data);
    }

    /**
     * @author WeSSaM
     * @param $ref
     * @param array $data
     * @param string $collection
     * @return mixed
     */
    public function update($ref, $data = array(), $collection = 'orders')
    {
        $data_collection = $this->firestore->collection($collection)->document($ref);

        $data_collection->update([
            $data
        ]);
        return $data_collection;

//        return $this->firestore->collection($collection)->document($ref)->update($data);
    }

    /**
     * @author WeSSaM
     * @param $ref
     * @param string $collection
     * @return mixed
     */
    public function find($ref, $collection = 'orders')
    {

        return $this->firestore->collection($collection)->document($ref)->snapshot()->data();
    }

    /**
     * @author WeSSaM
     * @param $ref
     * @return mixed
     */
    public function delete($ref, $collection = 'orders')
    {
        // TODO: Implement delete() method.
        return $this->firestore->collection($collection)->document($ref)->delete();
    }

    /**
     * @author WeSSaM
     * @return FirestoreClient
     */
    public function firestore()
    {
        return $this->firestore;
    }

    /**
     * @author WeSSaM
     * @param $branchId
     * @param $token
     * @return \Google\Cloud\Firestore\DocumentReference
     */
    public function tokenRef($branchId, $token)
    {
        return $this->firestore()->collection('branches')
            ->document($branchId)->collection('orders')
            ->document($token);
    }
}