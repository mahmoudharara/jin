export default [
    {
        component: 'input',
        model: 'name',
        label: 'name',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'image',
        model: 'icon_image',
        label: 'icon',
        image_url_option: 'icon_url',
    }, {
        component: 'input',
        model: 'example',
        label: 'example',
        rules: {
            required: false,
        },

    },
    {
        component: 'input',
        model: 'currency',
        label: 'currency',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'input',
        model: 'notification_text',
        label: 'notification_text',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'input',
        model: 'short_name',
        label: 'short_name',
        rules: {
            required: true,
        },

    },
    {
        component: 'input',
        model: 'intro_state',
        label: 'intro_state',
        rules: {
            required: true,
        },

    },
    {
        component: 'tree',
        model: 'app_id',
        label: 'app.name',
        option_name: 'name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'app.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'places',
        label: 'locations_data',
        option_name: 'name',
        option_value: 'id',
        "search-nested": true,
        multiple: true,
        endPoint: {route: 'config.places', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'languages',
        label: 'languages.name',
        option_name: 'value',
        option_value: 'id',
        "search-nested": true,
        multiple: true,
        // endPoint: {route: 'language.index', params: {no_pagination: true}},
        vuex: {
            module: 'setting',
            getter: 'getLanguages',
            filter: function (options) {
                return options;
            },
        },
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'timezone',
        label: 'timezone',
        option_name: 'text',
        option_value: 'id',
        multiple: false,
        translated_labels: true,
        options: [
            {
                text: 'Europe/Istanbul',
                id: 'Europe/Istanbul',
            },
            {
                text: 'Asia/Amman',
                id: 'Asia/Amman'
            },
            {
                text: 'Asia/Jerusalem',
                id: 'Asia/Jerusalem'
            },



            {
                text: 'Asia/Qatar',
                id: 'Asia/Qatar'
            },
            {
                text: 'Asia/Riyadh',
                id: 'Asia/Riyadh'
            },
            {
                text: 'Asia/Beirut',
                id: 'Asia/Beirut'
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'default_language',
        label: 'default_language',
        option_name: 'value',
        option_value: 'locale',
        "search-nested": true,
        multiple: false,
        // endPoint: {route: 'language.index', params: {no_pagination: true}},
        vuex: {
            module: 'setting',
            getter: 'getLanguages',
            filter: function (options) {
                return options;
            },
        },
        rules: {
            required: true,
        },
    },
    {
        component: "switch",
        model: "is_delivery_on_time",
        label: "is_delivery_on_time",
    },
    {
        component: "input",
        model: "delivery_time",
        label: "delivery_time_text",
    },
    {
        label: 'latitude',
        class: 'col-md-6',
        model: 'latitude',
        component: 'input',
    },
    {
        label: 'longitude',
        class: 'col-md-6',
        model: 'longitude',
        component: 'input',
    },
    {
        component: 'repeater',
        model: 'close_data',
        label: 'app.close_data',
        inputs: [
            [
                {
                    component: 'image',
                    model: 'image',
                    label: 'image',
                    image_url_option: 'image_url',
                },
                {
                    component: 'input',
                    model: 'link',
                    label: 'link',
                },
                {
                    component: 'input',
                    model: 'virsion',
                    label: 'virsion',
                },
                {
                    component: "switch",
                    model: "status",
                    label: "status",
                    value: 1,
                },
            ]
        ],
        rules: {
            required: true,
        },
    },


]
