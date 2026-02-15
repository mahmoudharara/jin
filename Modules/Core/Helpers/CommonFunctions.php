<?php
/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 24/11/2020
 * Time: 4:34 م
 */


//function load_resource_pagination($resourceClass = null, \Illuminate\Pagination\LengthAwarePaginator $paginator)
//{
//    $data = $paginator->getCollection();
//    if ($resourceClass != null) {
//        $data = $resourceClass::collection($paginator->getCollection());
//    }
//    $result['data'] = $data;
//    $temp = $paginator->toArray();
//    unset($temp['data']);
//    $result['paginator'] = $temp;
//
//    return $result;
//}
if (!function_exists('send_notification_for_models')) {
    /**
     * send notification for models or a single one
     * @param $data
     * @param null $models
     * @author Amr
     */
    function send_notification_for_models($data, $model, $topic, $models = null)
    {

        $_data = collect($data);
        $savingFlag = $_data->get('save',true);
        $data = $_data->except('save')->toArray();

        if (!$models) {

            send_notification($data, 'topic', $topic, function ($response, $_self) use ($model,$savingFlag) {
                $model::all()->each(function ($model) use ($response, $_self,$savingFlag) {

                    if($savingFlag)
                        $model->notifications()->create(array_merge($_self->getData() , ['type' => collect($_self->getData())->get('type') , 'payload' =>$_self->getData() ]));
                });
            });
        } else if ($models instanceof \Illuminate\Database\Eloquent\Collection) {

            $models->chunk(5)->each(function ($chunk) use ($data, $topic,$savingFlag) {

                $transformedChunks = $chunk->map(function ($model) use ($topic) {
                    return "'$topic-$model->id' in Topics";
                });
                $condition = $transformedChunks->implode(' || ');
                send_notification($data, 'condition', $condition, function ($response, $_self) use ($chunk,$savingFlag) {
                    $chunk->each(function ($model) use ($response, $_self,$savingFlag) {
                        if($savingFlag === true)
                            $model->notifications()->create(array_merge($_self->getData() , ['type' => collect($_self->getData())->get('type') , 'payload' =>$_self->getData() ]));
                    });
                });
            });
        } else {

            send_notification($data, 'condition', "'$topic-$models->id' in Topics", function ($response, $_self) use ($models,$savingFlag) {
                if($savingFlag === true)
                    $models->notifications()->create(array_merge($_self->getData() , ['type' => collect($_self->getData())->get('type') , 'payload' =>$_self->getData() ]));
            });
        }
    }
}
