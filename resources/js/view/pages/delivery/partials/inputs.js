
import {deliveryTypes} from '../../../../config/constant';
export default [
    {
        component: 'input',
        model: 'full_name',
        label: 'name',
        rules: {
            required: true,
        },
        multiLang: false,
    },
    {
        component: 'input',
        model: 'mobile',
        label: 'mobile',
        rules: {
            required: true,
        },
        multiLang: false,
    },
    {
        component: 'tree',
        model: 'type',
        label: 'type',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        // endPoint: {route: 'location.index', params: {no_pagination: true}},
        options : deliveryTypes,
        rules: {
            required: true,
        },
    },
    {
        component: 'input',
        model: 'password',
        label: 'password',
        rules: {
            required: true,

        },
        multiLang: false,
    },
    {
        component: 'input',
        model: 'vehicle_type',
        label: 'delivery.vehicle_type',
        rules: {
            required: false,
        },
        multiLang: false,
    },{
        component: 'input',
        model: 'vehicle_number',
        label: 'delivery.vehicle_number',
        rules: {
            required: false,
        },
        multiLang: false,
    },
    {
        component: 'tree',
        model: 'location_id',
        label: 'location',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'location.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },





]
