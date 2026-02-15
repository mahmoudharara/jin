export default [
    {
        component: 'input',
        model: 'name',
        label: 'item.name',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'input',
        model: 'unit',
        label: 'unit',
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
        component: 'tags',
        model: 'keyword',
        label: 'keywords',
        rules: {
            required: false,
        },
        multiLang: false,
    },
    {
        component: 'input',
        model: 'barcode',
        label: 'barcode',
        rules: {
            required: false,
        },
    },
    {
        component: 'input',
        model: 'price',
        label: 'price',
        inputType: 'text',
        rules: {
            required: true,
        },
    },
    {
        component: 'input',
        model: 'discount_price',
        label: 'discount_price',
        inputType: 'text',
        rules: {
            required: false,
        },
    },
    {
        component: 'input',
        model: 'limit_store_buy',
        label: 'limit_store_buy',
        inputType: 'number',
        rules: {
            required: false,
        },
    },
    {
        component: 'input',
        model: 'highest_quantity',
        label: 'highest_quantity',
        inputType: 'number',
        rules: {
            required: true,
        },
    },
    {
        component: 'category',
        model: 'categories',
        label: 'place_of_presentation',
        rules: {
            required: true,
        },
    },
    {
        component: 'place',
        model: 'prices',
        label: 'location_prices',
        rules: {
            required: false,
        },
    },
    // {
    //     component: 'custom-select',
    //     selectProps: {
    //         model: 'category_id',
    //         label: 'category.name',
    //         option_name: 'locale_name',
    //         "search-nested": true,
    //         "flatten-search-results": true,
    //         "value-consists-of": "BRANCH_PRIORITY",
    //         normalizer: function (node) {
    //             return {
    //                 id: node.id,
    //                 label: node.locale_name,
    //                 children: null
    //             }
    //         },
    //         vuex: {
    //             module: 'setting',
    //             getter: 'getCategories',
    //             filter: function (options) {
    //                 return options;
    //             },
    //         },
    //         rules: {
    //             required: true,
    //         }
    //     },
    //     inputs: [
    //         {
    //             component: 'select',
    //             model: 'sub_category_id',
    //             options: [
    //                 {
    //                     name: 'ff',
    //                     id: 1,
    //                 },
    //                 {
    //                     name: '222ff',
    //                     id: 2,
    //                 },
    //             ],
    //             option_name: 'name',
    //             option_value: 'id',
    //         }
    //     ],
    //     model: 'categories',
    //     label: 'category.name',
    //     rules: {
    //         required: true,
    //     },
    // },
    {
        component: 'tree',
        model: 'feature_id',
        label: 'feature.name',
        option_name: 'name_ar',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'feature.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    {
        component: 'tree',
        model: 'brands_id',
        label: 'brand.name',
        option_name: 'name_ar',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'brand.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    {
        component: "switch",
        model: "has_note",
        label: "has_note",
    },
    {
        component: "input",
        model: "hint_note",
        label: "hint_note",
    },

    // {
    //     component: 'tree',
    //     model: 'category_id',
    //     label: 'category.name',
    //     option_name: 'locale_name',
    //     option_value: 'id',
    //     hide_children: true,
    //     "search-nested": true,
    //     "flatten-search-results": true,
    //     "value-consists-of": "BRANCH_PRIORITY",
    //     // "disable-branch-nodes": true,
    //     multiple: false,
    //     // options: [
    //     //     {
    //     //         id: 1,
    //     //         locale_name: 'ffff'
    //     //     }
    //     // ],
    //     // vuex: {
    //     //     module: 'setting',
    //     //     getter: 'getCategories',
    //     //     filter: function (options) {
    //     //         return options;
    //     //     },
    //     // },
    //     endPoint: {route: 'category.index', params: {no_pagination: true}},
    //     rules: {
    //         required: true,
    //     },
    // },
    {
        component: 'image',
        model: 'image',
        label: 'item.image',
        image_url_option: 'image_url',
        rules: {
            required: true,
        },
        styleAttribute: 'width:250px !important ;height : 250px !important',
    },

    {
        component: "switch",
        model: "active",
        label: "status",
        value: true,
    },

]
