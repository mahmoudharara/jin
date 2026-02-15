<?php


namespace App\Traits;


use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

trait SetTimeZone
{
    public $tz = 'UTC';

    public function getTz(Request $request)
    {
        if ($timezone = $request->header('Timezone'))
            $this->tz = $timezone;

    }

    public function getCreatedAtAttribute($value)
    {
        dd($value);
        try {
            return (new Carbon($value))->setTimezone(new CarbonTimeZone($this->getTz()));
        } catch (\Exception $e) {
            return 'Invalid DateTime Exception: ' . $e->getMessage();
        }
    }

    public function getUpdatedAtAttribute($value)
    {
        try {
            return (new Carbon($value))->setTimezone(new CarbonTimeZone($this->getTz()));
        } catch (\Exception $e) {
            return 'Invalid DateTime Exception: ' . $e->getMessage();
        }
    }
}
