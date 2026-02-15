<?php

namespace Modules\Admin\Http\Controllers;


use App\Customer;
use App\TimeWorkingDaily;
use App\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Modules\Admin\Repositories\CategoryRepository;
use Modules\Admin\Repositories\ChatMessageRepository;
use Modules\Admin\Repositories\WorkTimeRepository;
use Modules\Core\Http\Controllers\BaseEndpoint;
use Modules\Core\Http\Requests\BaseRequest;
use Modules\Core\Repositories\FirestoreRepository;

class ChatMessageController extends BaseEndpoint
{

    private $firestoreRepository;

    public function __construct(FirestoreRepository $firestoreRepository)
    {

        $this->firestoreRepository = $firestoreRepository;
        parent::__construct();

    }


    /**
     * endpoint's repo.
     * @author WeSSaM
     * @var ChatMessageRepository
     */
    protected $repository = ChatMessageRepository::class;

    /**
     * endpoint's request
     * .
     * @author WeSSaM
     * @var BaseRequest
     */
    protected $request = BaseRequest::class;


    public static function getModelName()
    {
        return trans('admin.work_time');
    }

    /**
     * @param Request $request
     * @return mixed
     * @throws \Google\Cloud\Core\Exception\NotFoundException
     */
    public function store(Request $request)
    {
        $collections = $this->firestoreRepository->getRef('apps/1/countries/1/conversation/2467')->collections();

        $messages = [];
        $users = [];


        foreach ($collections as $collection) {
            $documents = $collection->documents();
            if ($collection->id() == 'messages')
                foreach ($documents as $document) {
                    $messages[] = $document->data();

                }

            if ($collection->id() == 'users')
                foreach ($documents as $document) {
                    $user = $document->data();
                    if ($user['userType'] == 'admin')
                        $request['user_id'] = $user['_id'];

                    if ($user['userType'] == 'user')
                        $request['customer_id'] = $user['_id'];


                    $users[] = $document->data();
                }

        }

        $request['country_id'] = auth_user()->current_country;
        $request['users'] = json_encode($users);
        $request['messages'] = json_encode($messages);
//dd($request->all());
        $model = $this->created($this->__getRepository()->store($request), $request);

        $resource = $this->__getRepository()->getResource();
        return response()->api(SUCCESS_STATUS, trans('lang.saved_successfully', ['attribute' => static::getModelName()]), (new $resource($model))->serializeForFind($request));
    }

    public function newRoom(Request $request)
    {
        $customer = Customer::find($request->room_id);
        $token = $customer->country->token ?? '';
        $chat_id =$customer->country->chat_id ?? '';
        if ($customer)
            $users = User::where(function ($q) use ($customer) {
                $q->where('role_id', 5)->whereJsonContains('countries', $customer->country_id)->whereNotNull('fcm_token');
            })->orWhere(function ($q) {
                $q->where('role_id', 4)->whereNotNull('fcm_token');
            })->pluck('fcm_token')->toArray();


//dd($request->all());
        $fields = array(
            'registration_ids' => $users ?? [],
            'notification' => [
                'title' => trans('lang.new_room_chat'),
                'body' => trans('lang.new_room_chat'),

            ],
            'data' => [
                'title' => trans('lang.new_room_chat'),
                'body' => trans('lang.new_room_chat'),

            ],
        );
        $messagge =
            "رقم الزبون :# " . $customer->id . "\n" .
            "العملية :  " . trans('lang.new_room_chat') . "\n" .
            "الزبون:" . $customer['first_name'] . " " . $customer['last_name'] . "\n";

        $this->notify($fields);
 
        if ($token && $chat_id)
        $this->sendTelegramNotify($token ,$chat_id ,$messagge);

    }
}

