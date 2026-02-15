<?php

namespace Modules\Admin\Repositories;


use App\ChatMessage;
use App\Contacts;
use Illuminate\Http\Request;
use Modules\Admin\Http\Resources\ChatMessageResource;
use Modules\Admin\Http\Resources\ContactResource;
use Modules\Core\Repositories\Api\BaseRepository;

class ChatMessageRepository extends BaseRepository
{
    /**
     * @var string
     */
    public $model = ChatMessage::class;

    /**
     * @var string
     */
    public $resource = ChatMessageResource::class;



}
