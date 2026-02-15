<?php

/**
 * Created by PhpStorm.
 * User: WeSSaM
 * Date: 30/10/2019
 * Time: 10:59 AM
 */

use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

/**
 *
 * @param $img
 * @param string $size
 * @return \Illuminate\Contracts\Routing\UrlGenerator|string
 * @author WeSSaM
 */

function image_url($img, $size = '')
{
//    return (!empty($size)) ? url('image/' . $size . '/' . $img) : url('image/' . $img);
    return (!empty($size)) ? url('files/' . $size . '/' . $img) : url('files/' . $img);
}

function image_url_locations($img, $size = '')
{
    return (!empty($size)) ? url('Locations/' . $size . '/' . $img) : url('Locations/' . $img);
}
function image_url_files($img, $size = '')
{
    return (!empty($size)) ? url('files/' . $size . '/' . $img) : url('files/' . $img);
}

function image_url_notification($img, $size = '')
{
    return (!empty($size)) ? url('files/notifications/' . $size . '/' . $img) : url('files/notifications/' . $img);
}

/**
 * return current system languages
 *
 * @return array
 * @author @WeSSaM
 */
function locales()
{
    return config('languages');
}


/**
 * @param $attribute
 * @param string $locale
 * @return string
 */
function attributesByLocale($attribute, $locale = 'en')
{
    $attributes = [];
    foreach (locales() as $i => $currentLocale) {
        if ($locale != $currentLocale)
            $attributes[$i] = $attribute . '.' . $currentLocale;
    }
    return implode(",", $attributes);
}


/**
 * @param $timestamp
 * @return string
 */
function get_date_from_timestamp($timestamp)
{
    return \Carbon\Carbon::parse($timestamp)->format('Y-m-d');
}


function get_date_and_time_format($timestamp)
{
   $line1= \Carbon\Carbon::parse($timestamp)->format('Y-m-d');
      $line2= \Carbon\Carbon::parse($timestamp)->format('H:i');
      return $line1."\n".$line2;
}


/**
 * @param $attachment
 * @param $extension
 * @return mixed
 */
function get_original_filename($attachment, $extension)
{
    return str_replace('.' . $extension, '', $attachment->getClientOriginalName());
}


/**
 * @param $paginator
 * @param $resource
 * @return mixed
 */
function resourcePaginator($paginator, $resource)
{
    $collection = $resource::collection($paginator->getCollection());
    $paginator->setCollection($collection->collection);
    return $paginator;
}

/**
 * @param $image
 * @return \Illuminate\Contracts\Routing\UrlGenerator|string
 */
function imageUrl($image)
{
    return url('image/' . $image);
}


/**
 * @param string $path
 * @return string
 */
function db_migrations_path($path = '')
{
    return database_path('\migrations\\' . $path);
}


/**
 * @return string
 */
function db_multi_tenant_path()
{
    return db_migrations_path('\multi_tenant');
}


/**
 * @param $migration
 * @return string|string[]|null
 */
function get_table_from_migration($migration)
{
    return preg_replace('/(.*)create_(.*)_table(.*)/sm', '\2', $migration->migration);
}


/**
 * @param array $array
 * @return array
 */
function custom_array_map($array = [])
{
    return array_map(function ($object) {
        if ($object['id'])
            return $object['id'];

        return $object;
    }, $array);
}


/**
 * @param $s
 * @return bool
 */
function is_base64($s)
{
    return (bool)preg_match('/^[a-zA-Z0-9\/\r\n+]*={0,2}$/', $s);
}


/**
 * @param $attachment
 * @return \Illuminate\Contracts\Routing\UrlGenerator|string
 */
function file_url($attachment)
{
    return isset($attachment) && !empty($attachment) ? url('file/' . $attachment) : '';
}

function parse_to_carbon($timestamp)
{
    return $timestamp ? \Carbon\Carbon::parse($timestamp) : null;
}


function prepare_error_attrs_keys($errors)
{
    $new = [];
    foreach ($errors->getMessages() as $key => $error) {
        $new[(strpos($key, '.') !== false) ? explode('.', $key)[0] : $key] = $error;
    }
    return $new;
}


/**
 * @param $slug
 * @return string
 * @throws Exception
 * @author WeSSaM
 */
function map_class($slug)
{
    switch ($slug) {
        case 'address' :
            return \Core\Company\Models\Address::class;
        case 'general_address' :
            return \Core\Company\Models\GeneralAddress::class;
//        default :
//            throw new Exception(trans('lang.unknown_class_name'), RESOURCE_NOT_FOUND);
    }
}


function auth_user()
{
    return auth(USER_GUARD)->user();
}

function auth_customer()
{

    return auth(CUSTOMER_GUARD)->user();
}
function auth_delivery()
{
    return auth(DELIVERY_GUARD)->user();
}


if (!function_exists('filter_request')) {
    /**
     * this function is used to filter the
     * request attributes and remove
     * attributes that make problem with database filters
     *
     * @param $request
     * @return mixed
     * @author WeSSaM
     */
    function filter_request($request)
    {
        foreach (blocked_requests_filter() as $index => $value) {
            unset($request[$value]);
        }
        return $request;
    }
}

if (!function_exists('blocked_requests_filter')) {
    /**
     * the blocked name request values
     * @author WeSSaM
     */
    function blocked_requests_filter()
    {
        return ['page', 'resource_path'];
    }
}


if (!function_exists('load_resource_pagination')) {
    /**
     * this function is used to build new pagination structure
     * to simplify the processing of response in the front end
     *
     * new structure
     * response [
     *      data => [],
     *      paginator => {}
     * ]
     *
     * @param $resourceClass
     * @param \Illuminate\Pagination\LengthAwarePaginator $paginator
     * @return mixed
     * @author WeSSaM
     */
    function load_resource_pagination($resourceClass, \Illuminate\Pagination\LengthAwarePaginator $paginator)
    {
        $data = $paginator->getCollection();
        $class = get_model($data);
        if (is_null($class)) {
            $class = request()['resource_path'];
        }
        if ($resourceClass != null) {
            $data = $resourceClass::collection($paginator->getCollection());
        }
        $result['data'] = $data;
        $temp = $paginator->toArray();
        unset($temp['data']);
        $result['paginator'] = $temp;
        $result['columns'] = [];
//        dd($class);
        if (!isset($class))
            return $result;

        try {
            if (isset($class::$columns)) {
                $result['columns'] = $class::$columns;
            }
        } catch (Exception $exception) {
            return $result['columns'] = [];
        }
        if (isset($class::$filters)) {
            $result['filters'] = $class::$filters;
        }
        if (isset($class::$actions)) {




            $result['actions'] = $class::$actions;
        }
        if (isset($class::$actionsGroup)) {
            $result['actions_group'] = $class::$actionsGroup;
        }
        return $result;
    }
}

if (!function_exists('is_json')) {
    /**
     * this function is used to check whether the
     * came string is json
     * if so, return the decode of it
     * otherwise return false
     *
     * @param $content
     * @return bool|mixed
     * @author WeSSaM
     */
    function is_json($content)
    {
        $data = json_decode($content);
        return (json_last_error() == JSON_ERROR_NONE) ? $data : FALSE;

    }
}

if (!function_exists('json_attributes')) {
    /**
     * this function is used to get the
     * data of json object then return it
     * as list
     *
     *
     * @param $json
     * @return bool|mixed|string|null
     * @author WeSSaM
     */
    function json_attributes($json)
    {
        if (!$parsedJson = is_json($json))
            return null;

        try {
            return implode(',', (array)$parsedJson);
        } catch (Exception $exception) {
            return $parsedJson;
        }
    }
}

if (!function_exists('get_model')) {
    /**
     * this function is used to return the model
     * of object we use here
     * if we used resource class, function will call itself until get
     * the leaf node that have instance from \Illuminate\Database\Eloquent\Model class
     *
     * @author WeSSaM
     */
    function get_model($model)
    {
        $firstObject = $model->first();
        if ($firstObject instanceof JsonResource) {
            return get_model($firstObject);
        }
        if ($firstObject instanceof \Illuminate\Database\Eloquent\Model)
            return get_class($firstObject);
    }

}
if (!function_exists('get_resource_name')) {
    /**
     * this function returns the name of resource which
     * is the name of object's class
     * all resource name will be returned in lower case¬
     *
     * @author WeSSaM
     */
    function get_resource_name($classPath)
    {
        $pathPartials = explode('\\', $classPath);
        return strtolower(end($pathPartials));
    }

}
if (!function_exists('parse_filters')) {
    /**
     * this function parses the filters came as Base64 encoding
     * form the front end
     *
     * @param String $filter
     * @return \Illuminate\Support\Collection
     * @throws Exception
     */
    function parse_filters($filter)
    {
        return app()->makeWith(\App\Filters\Filter::class, $filter)->parseFilters($filter);
    }
}

if (!function_exists('array_to_collection')) {
    /**
     * this function converts array to collection
     *
     * @param $filters
     * @return \Illuminate\Support\Collection
     * @author WeSSaM
     */
    function filters_to_collection($filters)
    {
        return collect($filters);
    }
}

if (!function_exists('sanitize_filters')) {
    /**
     * this function removes the empty filters
     * which they may null or empty string
     *
     * @param $filters
     * @return  \Illuminate\Support\Collection
     * @author WeSSaM
     */
    function sanitize_filters($filters)
    {
        $collection = filters_to_collection($filters);
        $notEmptyCollection = $collection->filter(function ($item) {
            return $item['value'] != null || trim($item['value']) != '';
        });
        return $notEmptyCollection;
    }
}

if (!function_exists('query_template')) {
    /**
     * this function contains all query templates
     *
     * @return array
     * @author WeSSaM
     */
    function query_template()
    {
        return [
            'like' => '%{value}%',
            '=' => '{value}',
            '!=' => '{value}',
            '<>' => '{value}',
            '<' => '{value}',
            '>' => '{value}',
            '<=' => '{value}',
            '>=' => '{value}',
        ];
    }
}

if (!function_exists('build_template')) {
    /**
     * gets back the template of
     * operand
     *
     * @param $operand
     * @param $value
     * @return mixed
     * @throws Exception
     * @author WeSSaM
     */
    function build_template($operand, $value)
    {
        try {
            $templateConstant = '{value}';
            $template = query_template()[$operand];
            return str_replace($templateConstant, $value, $template);
        } catch (Exception $exception) {
            throw new \Exception('invalid operand');
        }
    }
}


if (!function_exists('build_query')) {
    /**
     * this function is used to build the query of
     * filters
     *
     * @param \Illuminate\Support\Collection $filters
     * @return array
     * @author WeSSaM
     */
    function build_query(\Illuminate\Support\Collection $filters)
    {
        $query = '';
        $values = [];
        $delimiter = ' and ';
        $relations = [];
//        dd($filters->all());
        $filters->each(function ($item) use (&$query, &$values, $delimiter, &$relations) {
//            $joinResult = join_relations($item);
            if (isset($item['relation'])) {
                $relations = relation_query($relations, $item, $delimiter);
                return;
//                $relationQuery = prepare_query($item['relation']['field'], $item['operand'], $delimiter);
////                "`{$item['relation']['field']}` {$item['operand']} ? $delimiter";
//                $relations[$item['relation']['name']] = [
//                    'query' => $relationQuery,
//                    'values' => [$item['value']]
//                ];
//                return;
            }
            $localQuery = prepare_query($item['filter_name'], $item['operand'], $delimiter); //"`{$item['filter_name']}` {$item['operand']} ? $delimiter";
//            echo '$joinResult : ' . $joinResult;
//            echo '<br/>';
//            echo '$localQuery : ' . $localQuery;
//            if ($joinResult)
//                $query .= $joinResult;
//            else
//                $query .= $localQuery;
//            $query .= $joinResult . ' and ' . $localQuery;
            $query .= $localQuery;
            $query = rtrim($query, $delimiter);
            array_push($values, build_template($item['operand'], $item['value']));
            return $item;
        });
//        dd(['query' => $query, 'values' => $values, 'relations' => $relations]);

        return ['query' => $query, 'values' => $values, 'relations' => $relations];
    }
}

if (!function_exists('relation_query')) {
    function relation_query($relations, $item, $delimiter)
    {
        if (!isset($item['relation'])) {
            return $relations;
        }
        $relationQuery = '';
        $values = [];
        if (isset($relations[$item['relation']['name']])) {
            $relationQuery = $relations[$item['relation']['query']] ?? '';
        }
        if (isset($relations[$item['relation']['name']])) {
            $values = $relations[$item['relation']['values']] ?? [];
        }
        $relationQuery .= prepare_query($item['relation']['field'], $item['operand'], $delimiter);
        array_push($values, build_template($item['operand'], $item['value']));
//                "`{$item['relation']['field']}` {$item['operand']} ? $delimiter";
        $relations[$item['relation']['name']] = [
            'query' => $relationQuery,
            'values' => $values
        ];
        return $relations;
    }
}

if (!function_exists('prepare_query')) {
    function prepare_query($field, $operand, $delimiter)
    {
        $query = "`{$field}` {$operand} ? $delimiter";
        $query = rtrim($query, $delimiter);
        return $query;
    }
}

if (!function_exists('current_account')) {
    /**
     * get the current account
     * this function is used to get
     * the current account of sessioned admin
     *
     * @return mixed
     * @throws Exception
     * @author WeSSaM
     */
    function current_account()
    {
        $companyBriefName = request()->header('company', null);
        if (!$companyBriefName)
            throw new Exception('Company is not supported');
        DB::setDefaultConnection('mysql');
        $company = Company::where('brief_name', 'like', '%' . $companyBriefName . '%')->first();
        if (!$company)
            throw new \Illuminate\Database\Eloquent\ModelNotFoundException();
        return $company->account;
    }


    /**
     * @param $prefix
     * @param $controller
     * @param $function
     */
    function crud_routes($prefix, $controller, $function = null)
    {
        $controller = class_basename($controller);
        Route::group(['prefix' => $prefix, 'as' => $prefix . '.'], function () use ($controller, $function) {
            Route::get('/get', ['as' => 'get', 'uses' => $controller . '@index']);
            Route::post('/create', ['as' => 'store', 'uses' => $controller . '@store']);
            Route::group(['prefix' => '{id}'], function () use ($controller) {
                Route::match(['put', 'post'], '/update', ['as' => 'update', 'uses' => $controller . '@update']);
                Route::delete('/delete', ['as' => 'delete', 'uses' => $controller . '@delete']);
                Route::patch('/active', ['as' => 'active', 'uses' => $controller . '@activate']);
                Route::get('/find', ['as' => 'find', 'uses' => $controller . '@find']);
            });
            if (isset($function))
                call_user_func($function);
        });
    }

}


if (!function_exists('is_update_request')) {
    /**
     * check if request is an update request
     * or not
     *
     * @return mixed
     * @author WeSSaM
     */
    function is_update_request()
    {
        return in_array(strtolower(request()->getMethod()), ['put', 'patch']);
    }
}


if (!function_exists('resource_routes')) {
    /**
     * resource routes
     *
     * @param $resource
     * @param $controller
     * @param null $func
     * @return mixed
     * @author WeSSaM
     */
    function resource_routes($resource, $controller, $func = null)
    {
        Route::resource($resource, $controller);
        Route::patch($resource . '/delete/group', $controller . '@deleteGroup');
        Route::patch($resource . '/{id}/status', $controller . '@updateStatus');
        if (is_callable($func)) {
            Route::group(['prefix' => $resource], function () use ($func, $controller, $resource) {
                call_user_func($func, $controller, $resource);
            });
        }
    }
}


if (!function_exists('current_system_languages')) {
    /**
     * return active languages for system
     *
     * @return mixed
     * @author WeSSaM
     */
    function current_system_languages()
    {
        return locales();
    }
}


if (!function_exists('convert_time_from_24_to_12')) {
    /**
     * return time in 12 hour
     *
     * @param $time
     * @return mixed
     * @author WeSSaM
     */
    function convert_time_from_24_to_12($time)
    {
        return date("g:i a", strtotime($time));
    }
}


if (!function_exists('format_time')) {
    /**
     * return formatted time based on parsed format
     * default is H:i
     *
     * @param $time
     * @param string $format
     * @return mixed
     * @author WeSSaM
     */
    function format_time($time, $format = "H:i")
    {
        return date($format, strtotime($time));
    }
}

if (!function_exists('diff_timestamp')) {
    /**
     * return formatted time based on parsed format
     * default is H:i
     *
     * @param $time
     * @param string $format
     * @return mixed
     * @author WeSSaM
     */
    function diff_timestamp($timestamp)
    {
        return Carbon::parse($timestamp)->diffForHumans();
    }
}

function diff_for_humans($timestamp)
{
    \Carbon\Carbon::setLocale('ar');
    return (is_string($timestamp)) ? \Carbon\Carbon::createFromTimestampUTC(strtotime($timestamp))->diffForHumans() : $timestamp->diffForHumans();
}

function getPeriod($time)
{

    if (date('A', strtotime($time)) == 'AM' || date('A', strtotime($time)) == "am") {
        $period = trans('api_text.am');
    } else {
        $period = trans('api_text.pm');
    }

    return $period;
}

function is_in_polygon($points_polygon, $vertices_x, $vertices_y, $longitude_x, $latitude_y)
{
    $i = $j = $c = 0;
    for ($i = 0, $j = $points_polygon; $i < $points_polygon; $j = $i++) {
        if ((($vertices_y[$i] >= $latitude_y != ($vertices_y[$j] >= $latitude_y)) &&
            ($longitude_x <= ($vertices_x[$j] - $vertices_x[$i]) * ($latitude_y - $vertices_y[$i]) / ($vertices_y[$j] - $vertices_y[$i]) + $vertices_x[$i])))
            $c = !$c;
    }
    return $c;
}



if (!function_exists('current_locale')) {
    /**
     * return current system locale
     *
     * @return mixed
     * @author WeSSaM
     */
    function current_locale()
    {
        return app()->getLocale() && app()->getLocale() != "null" ? app()->getLocale() : config('app.fallback_locale') ;
    }

    function getDays($lang)
    {
        if ($lang == 'ar') {
            $days = [
                0 => 'الاحد',
                1 => 'الاثنين',
                2 => 'الثلاثاء',
                3 => 'الاربعاء',
                4 => 'الخميس',
                5 => 'الجمعة',
                6 => 'السبت',

            ];
        } elseif ($lang == 'tr')  {
            $days = [
                0 => 'Pazar',
                1 => 'Pazartesi',
                2 => 'Salı',
                3 => 'Çarşamba',
                4 => 'Perşembe',
                5 => 'Cuma',
                6 => 'Cumartesi',
            ];
            /*$days = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
            ];*/

        }else{
            $days = [
                0 => 'Sunday',
                1 => 'Monday',
                2 => 'Tuesday',
                3 => 'Wednesday',
                4 => 'Thursday',
                5 => 'Friday',
                6 => 'Saturday',
            ];
        }


        return $days;
    }

}
if (!function_exists('getLocaleByJson')) {
    /**
     * return current system locale
     *
     * @return mixed
     * @author WeSSaM
     */
    function getLocaleByJson($value)
    {
        if (!isset($locale))
            $locale = App::getLocale();


        if (is_object($value) || is_array($value))
            return $value[$locale] ?? '';


        return $value ? @json_decode($value)->$locale :null;
    }
}
