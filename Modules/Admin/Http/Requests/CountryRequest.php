<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CountryRequest extends FormRequest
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
            'app_id' => 'required',

        ];
    }
    public function messages()
    {
        return [
            'app_id.required' => 'الرجاء تحديد التطبيق الخاص بالدولة ',


        ];

    }
}
