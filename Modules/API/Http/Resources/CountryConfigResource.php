<?php


namespace Modules\API\Http\Resources;

use Modules\Core\Http\Resources\BaseResource;

class CountryConfigResource extends BaseResource
{
    /**
     * Transform the resource into an array.
     *
     * @param \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
         $details = 'details_'.$request->header('Accept-Language');
        $data = [
            'id' => $this->id,
            'facebook' => $this->fb,
            'twitter' => $this->tw,
            'youtube' => $this->yt,
            'instagram' => $this->yt,
            'whatsApp' => $this->wt,
            'mobile' => $this->wt,
            'local_details' => $this->$details,
        ];
        return $data;

    }


}
