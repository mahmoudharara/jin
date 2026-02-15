<?php

namespace Modules\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PieceRequest extends FormRequest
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
            'title'.'_'.app()->getLocale() => 'required',

        ];
    }
    public function messages()
    {

        return [
            'title'.'_'.app()->getLocale().'.required' => __('lang.title_required'),


        ];

    }
}
