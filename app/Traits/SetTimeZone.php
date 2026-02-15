<?php


namespace App\Traits;


use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

trait SetTimeZone
{
    public $tz = 'UTC';

    public function getTz()
    {
        if ($timezone = \request()->header('timezone'))
            $this->tz = $timezone;


    }

    public function getCreatedAtAttribute($value)
    {
        try {
            return (new Carbon($value))->setTimezone($this->tz);
        } catch (\Exception $e) {
            return 'Invalid DateTime Exception: ' . $e->getMessage();
        }


    }

    public function getUpdatedAtAttribute($value)
    {
        try {
            return (new Carbon($value))->setTimezone($this->tz);
        } catch (\Exception $e) {
            return 'Invalid DateTime Exception: ' . $e->getMessage();
        }
    }
}
