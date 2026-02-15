export default [
    {
        component: 'image',
        model: 'image',
        label: 'image',
        image_url_option: 'image_url',
        rules: {
            required: true,
        },
        class: "col-md-6",
        multiLang: true,
        styleAttribute: 'width:250px !important ;height : 250px !important',
    },

    {
        component: 'tree',
        model: 'locations',
        label: 'place.type',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: true,
        endPoint: {route: 'location.index', params: {no_pagination: true}},
    },
    {
        component: 'radio',
        model: 'customer_type',
        label: 'customer_type',
        option_name: 'text',
        option_value: 'id',
        translated_labels: true,
        options: [
            {
                text: 'all',
                id: 0
            },
            {
                text: 'customer_original_lang',
                id: 1
            },
            {
                text: 'customer_secondary_lang',
                id: 2
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'radio',
        model: 'type',
        label: 'slidersoffer.type',
        option_name: 'text',
        option_value: 'id',
        translated_labels: true,
        options: [
            {
                text: 'SliderLink',
                id: 1
            },
            {
                text: 'SliderCategory',
                id: 2
            },
            {
                text: 'SliderItem',
                id: 3
            },
            {
                text: 'NoInteractive',
                id: 4
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'item_ids',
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
        model: 'section_id',
        label: 'category.name',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'category.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },

    {
        component: 'input',
        model: 'url',
        label: 'link',
        rules: {
            required: true,
        },
    },

]