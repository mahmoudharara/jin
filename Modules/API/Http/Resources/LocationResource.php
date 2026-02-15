<?php


namespace Modules\API\Http\Resources;

use App\Orders;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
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
//        $translated = $this->appendTranslatedAttributes($request, 'name');
        return [
            'id' => $this->id,
            'locale_name' => $this->getAttributeByLocale($this->name),
            'location_data' => $this->location_data,

        ];
    }

    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function serializeForEdit($request)
    {
        return [
            'id' => $this->id,
            'locale_name' => $this->getAttributeByLocale($this->name),
            'today' => [
                'id' => Orders::ORDER_TODAY,
                'text' => trans('api_text.today'),
                'status' => (boolean)$this->is_work_time_today,
                'is_full' => $this->isFullOrderToday($request),
                'full_text' => trans('api_text.full_order'),
                'date' => $this->getDayWithDate(Carbon::now()),
            ],
            'tomorrow' => [
                'id' => Orders::ORDER_TOMORROW,
                'text' => trans('api_text.tomorrow'),
                'status' => (boolean)$this->is_work_time,
                'is_full' => $this->isFullOrderTomorrow($request),
                'full_text' => trans('api_text.full_order'),
                'date' => $this->getDayWithDate(Carbon::now()->addDay()),
            ],
            'payment_method' => [
                'cash' => [
                    'status' => $this->payment_method == 0 || $this->payment_method == 1 ? true : false,
                    'text' => trans('api_text.cash'),
                    'id' => 1,
                ],
                'credit_card' => [
                    'status' => $this->payment_method == 0 || $this->payment_method == 2 ? true : false,
                    'text' => trans('api_text.credit_card'),
                    'id' => 2,
                ],

            ],

        ];
    }

    private function getDayWithDate($date, $locale = null)
    {
        if (!isset($locale))
            $locale = App::getLocale();

        $date = Carbon::parse($date);
        $day = getDays($locale);
        return $day[$date->dayOfWeek] . ' ' . $date->format('d/m/Y');

    }

}
