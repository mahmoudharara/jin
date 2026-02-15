<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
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
        return[
            'name'.'_'.app()->getLocale() => 'required',
            'unit'.'_'.app()->getLocale() => 'required',

        ];
    }
    public function messages()
    {

        return [
            'unit'.'_'.app()->getLocale().'.required' => __('lang.unit_required'),
            'name'.'_'.app()->getLocale().'.required' => __('lang.name_required'),


        ];

    }
}
