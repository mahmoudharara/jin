export default [
    {
        component: 'tree',
        model: 'device',
        label: 'device_type',
        option_name: 'text',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        translated_labels: true,
        rules: {
            required: true,
        },
        options: [
            {
                id : 3,
                text : 'all'
            },
            {
                id : 1,
                text : 'Android'
            },
            {
                id : 2,
                text : 'IOS'
            },
        ]
    },
    {
        component: 'tree',
        model: 'type',
        label: 'link',
        option_name: 'text',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        translated_labels: true,
        rules: {
            required: true,
        },
        options: [
            // {
            //     id : 1,
            //     text : 'vegetables'
            // },
            // {
            //     id : 2,
            //     text : 'fruits'
            // },
            {
                id : 6,
                text : 'market'
            },
            {
                id : 5,
                text : 'SpecificItem'
            },
            // {
            //     id : 3,
            //     text : 'offers'
            // },
            {
                id : 4,
                text : 'outLink'
            },
        ]
    },
    {
        component: 'tree',
        model: 'category_id',
        label: 'category.name',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        translated_labels: true,
        rules: {
            required: false,
        },
        endPoint: {route: 'category.index', params: {no_pagination: true}},
    },
    {
        component: 'input',
        model: 'url',
        label: 'url',
        rules: {
            required: false,
        },
    },
    {
        component: 'tree',
        model: 'item_id',
        label: 'item.name',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        async: true,
        endPoint: {route: 'item.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },

    {
        component: 'tree',
        model: 'location_id',
        label: 'place.name',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        rules: {
            required: false,
        },
        endPoint: {route: 'location.index', params: {no_pagination: true}},
    },
    {
        component: 'input',
        model: 'title',
        label: 'notification.title',
        rules: {
            required: true,
        },
    },
    {
        component: 'text-area',
        model: 'message',
        label: 'notification.message',
        rules: {
            required: true,
        },
    },
    {
        component: 'image',
        model: 'image_large',
        label: 'notification.image',
        image_url_option: 'image_large_url',
        rules: {
            required: true,
        },
        styleAttribute: 'width:250px !important ;height : 250px !important',
    },

]
