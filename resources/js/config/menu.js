const currentDeliveryType = localStorage.getItem('delivery_type');

const menu = [
    {
        label: 'dashboard',
        to: {name: 'dashboard'},
        icon: 'flaticon2-architecture-and-city',
        component: 'aside-item',
    },
    {
        label: 'items_and_categories',
        component: 'aside-header',
    },

    {
        label: 'categories_and_items_sorting',
        to: {name: 'sort'},
        icon: 'flaticon-apps',
        component: 'aside-item',
    },
    {
        label: 'categories',
        to: {name: 'category.all'},
        icon: 'flaticon-apps',
        component: 'aside-item',
    },
    {
        label: 'items',
        to: {name: 'item.all'},
        icon: 'flaticon2-list-1',
        component: 'aside-item',
    },
    {
        label: 'products_groups',
        to: {name: 'products_group.all'},
        icon: 'flaticon2-list-1',
        component: 'aside-item',
    },
    {
        label: 'features',
        to: {name: 'feature.all'},
        icon: 'flaticon2-start-up',
        component: 'aside-item',
    },
    {
        label: 'brands',
        to: {name: 'brand.all'},
        icon: 'flaticon-menu-button',
        component: 'aside-item',
    },
    {
        label: 'stores',
        to: {name: 'store.all'},
        icon: 'fas fa-boxes',
        component: 'aside-item',
    },
    // {
    //     label: 'upload_random_amount',
    //     to: {name: 'store.uplodRandomAmount'},
    //     icon: 'fas fa-boxes',
    //     component: 'aside-item',
    // },
    {
        label: 'orders',
        component: 'aside-header',
    },
    {
        label: 'previous_orders',
        to: {name: 'order.previous'},
        icon: 'flaticon2-box',
        component: 'aside-item',
    },
    {
        label: currentDeliveryType==='on_time'?'today_orders_on_time':'today_orders_times',
        to: {name: 'order.today'},
        icon: 'flaticon-cart',
        component: 'aside-item',

    },
    {
        label: 'tomorrow_orders',
        to: {name: 'order.tomorrow'},
        icon: 'flaticon-open-box',
        component: 'aside-item',
        show:function (){
          return   currentDeliveryType!=='on_time';
        }
    },
    {
        label: 'setting',
        component: 'aside-header',
    },
    {
        label: 'reports_management',
        to: {name: 'report.show'},
        icon: 'far fa-file-alt',
        component: 'aside-item',
    },

    {
        label: 'notifications_management',
        to: {name: 'notification.send'},
        icon: 'flaticon-notes',
        component: 'aside-item',
    },

    {
        label: 'customers',
        to: {name: 'customer.all'},
        icon: 'fas fa-user',
        component: 'aside-item',
    },
    {
        label: 'deliveries',
        to: {name: 'delivery.all'},
        icon: 'flaticon2-placeholder',
        component: 'aside-item',
    },

    // {
    //     label: 'offers_slider',
    //     to: {name: 'offer-slider.all'},
    //     icon: 'far fa-images',
    //     component: 'aside-item',
    // },
    {
        label: 'sliders_management',
        to: {name: 'slider.all'},
        icon: 'flaticon2-image-file',
        component: 'aside-item',
    },
    {
        label: 'promo_code_management',
        to: {name: 'promo.all'},
        icon: 'fas fa-comment-dollar',
        component: 'aside-item',
    },

    {
        label: 'place_management',
        to: {name: 'place.all'},
        icon: 'fas fa-box',
        component: 'aside-item',
    },
    {
        label: 'pieces_management',
        to: {name: 'piece.all'},
        icon: 'fas fa-photo-video',
        component: 'aside-item',
    },
    {
        label: 'chat',
        to: {name: 'chat'},
        icon: 'fas fa-photo-video',
        component: 'aside-item',
    },
];
export default menu;
