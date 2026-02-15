export default [
    {
        component: 'input',
        model: 'title',
        label: 'title',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'text-area',
        model: 'description',
        label: 'description',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'input',
        model: 'banner',
        label: 'banner_text',
        rules: {
            required: true,
        },
        multiLang: true,
    },
    {
        component: 'tree',
        model: 'type',
        label: 'piece.type',
        option_name: 'text',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        translated_labels: true,
        options: [
            {
                text: 'main_slider',
                id: 9
            },
            {
                text: 'categories',
                id: 1
            },
            {
                text: 'brands',
                id: 2
            },
            {
                text: 'favorites',
                id: 3
            },
            {
                text: 'images_slider',
                id: 4
            },
            {
                text: 'images_banners',
                id: 5
            },
            {
                text: 'text_banners',
                id: 6
            },
            {
                text: 'static_images',
                id: 7
            },
            {
                text: 'items',
                id: 8
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'locations',
        label: 'locations',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: true,
        endPoint: {route: 'location.index', params: {no_pagination: true}},
    },
    {
        component: 'tree',
        model: 'products_source',
        label: 'products_source',
        option_name: 'text',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        translated_labels: true,
        options: [
            {
                text: 'categories',
                id: 'categories'
            },
            {
                text: 'groups',
                id: 'groups'
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'category_id',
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
        component: 'tree',
        model: 'group_id',
        label: 'group.name',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'products_group.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    {
        component: "input",
        label: "piece_items",
        model: "items"
    },
    {
        component: "input",
        label: "background_color",
        inputType: 'color',
        model: "background_color"
    },
    {
        component: "input",
        label: "text_color",
        inputType: 'color',
        model: "text_color"
    },
    // {
    //     component: 'image',
    //     model: 'image1',
    //     label: 'piece.image1',
    //     image_url_option: 'image1_url',
    //     class: 'col-md-4',
    //     rules: {
    //         required: true,
    //     },
    //     labelColumns: 12,
    //     labelColumnsLg: 12,
    //     styleAttribute: 'width:250px !important ;height : 250px !important',
    // },
    // {
    //     component: 'image',
    //     model: 'image2',
    //     label: 'piece.image2',
    //     image_url_option: 'image2_url',
    //     class: 'col-md-4',
    //     rules: {
    //         required: true,
    //     },
    //     labelColumns: 12,
    //     labelColumnsLg: 12,
    //     styleAttribute: 'width:250px !important ;height : 250px !important',
    // },
    // {
    //     component: 'image',
    //     model: 'image3',
    //     label: 'piece.image3',
    //     image_url_option: 'image3_url',
    //     class: 'col-md-4',
    //     rules: {
    //         required: true,
    //     },
    //     labelColumns: 12,
    //     labelColumnsLg: 12,
    //     styleAttribute: 'width:250px !important ;height : 250px !important',
    // },
    {
        component: "switch",
        model: "is_active",
        label: "status",
    },


]
