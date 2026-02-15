<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DeliveryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
//        dd($this->route('id'),request()->route('delivery.id'),request()->get('id'),request()->post('id'),
////            request()->input('delivery'));
//dd();
        return[
            'type' => 'required',
            'vehicle_type' => 'required',
            'location_id' => 'required',
            'mobile'=>' required|unique:delivery_team,mobile,'.request()->route('delivery').',id,deleted_at,NULL',

        ];
    }


    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'type.required' => 'الرجاء تحديد نوع الموصل',
            'location_id.required' => 'الرجاء تحديد المنطفة',
            'mobile.unique' => __('lang.number_exists'),


        ];

    }
}
