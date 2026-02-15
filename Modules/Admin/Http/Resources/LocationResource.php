<?php


namespace Modules\Admin\Http\Resources;

use App\LocationData;
use Illuminate\Support\Collection;
use Modules\Core\Http\Resources\BaseResource;

class LocationResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {

        $translated = $this->appendTranslatedAttributes($request, 'name');
        $translated_close_text= $this->appendTranslatedAttributes($request, 'close_text');
//        dd($translated,$this->name);
        $data = parent::toArray($request);
        return array_merge($data, $translated,$translated_close_text, [
            'type' => isset($this->parent_id) ? trans('lang.primary_place') : trans('lang.secondary_place'),
            'store_status'=>$this->store_status,
            'connect_with_arp' => $this->connect_with_arp,
            'branch_id_arp' => $this->branch_id_arp,
            'connect_with_sulala_moll' => $this->connect_with_sulala_moll,
            'error_coefficient' => $this->error_coefficient,
            'is_determine_working_hours'=>$this->is_determine_working_hours,
            'working_from'=>$this->working_hours?$this->working_hours['from']:null,
            'working_to'=>$this->working_hours?$this->working_hours['to']:null,
        ]);
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return array_merge($this->toArray($request), [
            'working_times' => PlaceWorkingTimeResource::collection($this->workingTimes),
            'json_prices' => json_decode($this->json_prices),
            'delivery' => [
                'today' => $this->sanitizeWorkTimes($this->dailyWorkTimes),
                'tomorrow' => $this->sanitizeWorkTimes($this->tomorrowWorkTimes),
                'is_work_time' => (int) $this->is_work_time,
                'is_work_time_today' => (int) $this->is_work_time_today,
            ],
            'locations' => LocationData::query()->where('location_id', $this->id)->get()
        ]);
    }

    /**
     * @param Collection $collection
     * @return array
     * @author WeSSaM
     */
    public function sanitizeWorkTimes(Collection $collection)
    {
        return array_map(function ($item) {
            return [
                'id' => $item['work_time_id'],
                'value' => $item['orders_number'],
            ];
        }, $collection->toArray());
    }
}
