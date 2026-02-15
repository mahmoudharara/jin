export default [
    {
        key: 'general_permissions',
        children: [
            {
                index: 0,
                label: 'main',
                value: 'main',
            },

            // {
            //     index: 2,
            //     label: 'sub_departments_management',
            //     value: 'sub_departments_management',
            // },
            {
                index: 1,
                label: 'address_change_requests',
                value: 'address_change_requests',
            },
            {
                index: 2,
                label: 'customer_message_management',
                value: 'customer_message_management',
            },
            {
                index: 3,
                label: 'pieces',
                value: 'pieces',
            },
            {
                index: 4,
                label: 'groups',
                value: 'groups',
            },
        ]
    },
    {
        key: 'items_and_category_store',
        children: [
            {
                index: 5,
                label: 'items',
                value: 'items_show',
            },
            {
                index: 6,
                label: 'category_and_subcategory',
                value: 'department_of_departments',
            },
            {
                index: 7,
                label: 'features',
                value: 'features',
            },
            {
                index: 8,
                label: 'brands',
                value: 'bradn',
            },
            {
                index: 9,
                label: 'stores_show',
                value: 'stores_show',
            },
            // {
            //     index: 18,
            //     label: 'add_and_edit',
            //     value: 'items_add_edit',
            // },
            // {
            //     index: 19,
            //     label: 'items_add_delete',
            //     value: 'items_add_delete',
            // },
            {
                index: 10,
                label: 'sort',
                value: 'sort',
            },

        ]
    },
    {
        key: 'orders_management',
        children: [
            {
                index: 11,
                label: 'order_daily',
                value: 'orders_daily_show',
            },
            {
                index: 12,
                label: 'order_tomorrow',
                value: 'order_tomorrow',
            },
            {
                index: 13,
                label: 'orders_archive',
                value: 'archives_orders_show',
            },
            // {
            //     index: 22,
            //     label: 'orders_daily_stuatus',
            //     value: 'orders_daily_stuatus',
            // },
            // {
            //     index: 23,
            //     label: 'print',
            //     value: 'orders_daily_print',
            // },
            // {
            //     index: 24,
            //     label: 'orders_daily_edit',
            //     value: 'orders_daily_edit',
            // },
            // {
            //     index: 25,
            //     label: 'orders_daily_delete',
            //     value: 'orders_daily_delete',
            // },
        ]
    },





    {
        key: '',
        children: [
            {
                //report
                index: 14,
                label: 'orders_and_distribution',
                value: 'orders_and_distribution',
            },
            {
                index: 15,
                label: 'view_and_show',
                value: 'custumer_show',
            },
            {
                index: 16,
                label: 'send_notification',
                value: 'customer_send_notification',
            },
            {
                index: 17,
                label: 'promo_code_management',
                value: 'promo_code_management',
            },
        ]
    },
    {
        key: '',
        children: [
            {
                index: 18,
                label: 'delivery_management',
                value: 'delivery_management',
            },
            {
                index: 19,
                label: 'slider_management_offers',
                value: 'slider_management_offers',
            },
            {
                index: 20,
                label: 'slider_image_management',
                value: 'slider_image_management',
            },
            {
                index: 21,
                label: 'view_and_show',
                value: 'district_management',
                     },
        ]
    },
    // {
    //     key: '',
    //     children: [
    //         {
    //             index: 9,
    //             label: 'slider_management_offers',
    //             value: 'slider_management_offers',
    //         },
    //         {
    //             index: 10,
    //             label: 'delivery_management',
    //             value: 'delivery_management',
    //         },
    //         {
    //             index: 11,
    //             label: 'slider_image_management',
    //             value: 'slider_image_management',
    //         },
    //         {
    //             index: 12,
    //             label: 'delivery_time_management',
    //             value: 'delivery_time_management',
    //         },
    //     ]
    // },
    // {
    //     key: 'customers',
    //     children: [
    //         {
    //             index: 13,
    //             label: 'view_and_show',
    //             value: 'custumer_show',
    //         },
    //         {
    //             index: 14,
    //             label: 'crud_operations',
    //             value: 'custumer_operation',
    //         },
    //         {
    //             index: 15,
    //             label: 'send_messages',
    //             value: 'customer_send_message',
    //         },
    //         {
    //             index: 16,
    //             label: 'send_notification',
    //             value: 'customer_send_notification',
    //         },
    //     ]
    // },


    // {
    //     key: 'orders_archive',
    //     children: [
    //         {
    //             index: 26,
    //             label: 'view_and_show',
    //             value: 'archives_orders_show',
    //         },
    //         {
    //             index: 27,
    //             label: 'edit',
    //             value: 'archives_orders_edit',
    //         },
    //         {
    //             index: 28,
    //             label: 'delete',
    //             value: 'archives_orders_delete',
    //         },
    //     ]
    // },
    // {
    //     key: 'store_management',
    //     children: [
    //         {
    //             index: 29,
    //             label: 'view_and_show',
    //             value: 'stores_show',
    //         },
    //         {
    //             index: 30,
    //             label: 'stores_add_transaction',
    //             value: 'stores_add_transaction',
    //         },
    //
    //     ]
    // },
    // {
    //     key: 'location_management',
    //     children: [
    //         {
    //             index: 31,
    //             label: 'view_and_show',
    //             value: 'district_management',
    //         },
    //         {
    //             index: 32,
    //             label: 'add',
    //             value: 'district_management_add',
    //         },
    //         {
    //             index: 33,
    //             label: 'delete',
    //             value: 'district_management_delete',
    //         },
    //     ]
    // },
]
