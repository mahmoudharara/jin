const currentDeliveryType = localStorage.getItem('delivery_type');

export default [
    {
        component: 'input',
        model: 'name',
        label: 'location.name',
        rules: {
            required: true,
        },

        multiLang: true,
    },
    {
        component: 'input',
        model: 'close_time',
        label: 'close_time_in_minutes',
        rules: {
            required: true,
        },
        hide:function (){

            return   this.currentCountryDeliveryType==='on_time';
        }
    },
    {
        component: 'tree',
        model: 'parent_id',
        label: 'place.type',
        placeholder : "place_placeholder",
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: false,
        endPoint: {route: 'location.index', params: {no_pagination: true}},
    },

    // parent_id
    // {
    //     component: 'radio',
    //     model: 'lang',
    //     label: 'customer_type',
    //     option_name: 'text',
    //     option_value: 'id',
    //     translated_labels: true,
    //     options: [
    //         {
    //             text: 'all',
    //             id: 0
    //         },
    //         {
    //             text: 'customer_original_lang',
    //             id: 1
    //         },
    //         {
    //             text: 'customer_secondary_lang',
    //             id: 2
    //         },
    //     ],
    //     rules: {
    //         required: true,
    //     },
    // },
    {
        component: 'radio',
        model: 'payment_method',
        label: 'payment_method',
        option_name: 'text',
        option_value: 'id',
        translated_labels: true,
        options: [
            {
                text: 'all',
                id: 0
            },
            {
                text: 'cash',
                id: 1
            },
            {
                text: 'credit_card',
                id: 2
            },
        ],
        rules: {
            required: true,
        },
    },
    {
        component: 'working-times',
        label: 'delivery_working_times_prices',
        model: 'delivery',
        hide:function (){

            return   this.currentCountryDeliveryType==='on_time';
        }


    },

    {
        component: 'input',
        model: 'minimum',
        label: 'minimum',
        placeholder : "minimum_placeholder",

        rules: {
            required: false,
        },
    },
    {
        component: 'input',
        model: 'delivery_price',
        label: 'default_delivery_price',
        rules: {
            required: false,
        },
    },
    {
        component: 'input',
        model: 'delivery_price_after',
        label: 'default_delivery_price_after',
        rules: {
            required: false,
        },
    },
    {
        component: 'repeater',
        model: 'json_prices',
        label: 'delivery_prices',
        inputs: [
            [
                {
                    component: 'input',
                    model: 'status',
                    label: 'the_price_of_the_order',
                },
                {
                    component: 'input',
                    model: 'price',
                    label: 'price',
                    inputType: 'number',
                },
                {
                    component: 'input',
                    model: 'price_after',
                    label: 'price_after',
                    inputType: 'number',
                },
            ]
        ],
        rules: {
            required: true,
        },
    },
    {
        component: "switch",
        model: "connect_with_arp",
        label: "connect_with_arp",
        value: false,
    },
    {
        component: 'input',
        model: 'branch_id_arp',
        label: 'branch_id_arp',
        rules: {
            required: false,
        },

    },
    {
        component: "switch",
        model: "connect_with_sulala_moll",
        label: "connect_with_sulala_moll",
        value: false,
    },
    {
        component: 'input',
        model: 'error_coefficient',
        label: 'error_coefficient',
        rules: {
            required: false,
        },

    },
    {
        component: "switch",
        model: "store_status",
        label: "store_status",
        value: 1,
    },

    {
        component: "switch",
        model: "is_determine_working_hours",
        label: "is_determine_working_hours",
        value: false,
    },



    {
        component: 'time',
        model: 'working_from',
        label: 'working_from',
        class:"col-md-6",
        rules: {
            required: false,
        },


        multiLang: false,
    },
    {
        component: 'time',
        model: 'working_to',
        label: 'working_to',
        class:"col-md-6",
        rules: {
            required: false,
        },

        multiLang: false,
    },
    {
        component: 'text-area',
        model: 'close_text',
        label: 'close_text',
        rules: {
            required: false,
        },

        multiLang: true,
    },


]
