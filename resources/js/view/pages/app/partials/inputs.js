export default [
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
        model: 'name',
        label: 'name',
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'location_times',
        label: 'app.location_times',
        option_name: 'text',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        options: [
            {
                id: 1,
                text: '24'
            },
            {
                id: 2,
                text: '12'
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'image',
        model: 'image',
        label: 'app.image',
        image_url_option: 'image_url',
        rules: {
            required: true,
        },
        class: "col-md-6",
        styleAttribute: 'width:250px !important ;height : 250px !important',
    },
    {
        component: 'image',
        model: 'print_image',
        label: 'app.print_image',
        image_url_option: 'print_image_url',
        rules: {
            required: true,
        },
        class: "col-md-6",
        styleAttribute: 'width:250px !important ;height : 250px !important',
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
                    label: 'app.virsion',
                },
                {
                    component: "switch",
                    model: "status",
                    label: "status",
                },
            ]
        ],
        rules: {
            required: true,
        },
    },
    {
        component: "switch",
        model: "active",
        label: "status",
    },

    // 'name',
    // 'code',
    // 'image',
    // 'print_image',
    // 'active',
    // 'close_data',
    // 'location_times',


]
