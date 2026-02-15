const API_URL = '/api/admin';
const CATEGORY_URI = 'category';
const ITEM_URI = 'item';
const FEATURE_URI = 'feature';
const BRAND_URI = 'brand';
const PIECE_URI = 'piece';
const PIECE_ITEM_URI = 'piece-item';
const SUB_CATEGORY_URI = 'sub-category';
const COUNTRY_URI = 'country';
const ORDER_URI = 'order';
const CONFIG_URI = 'config';
const ORDER_ITEM_URI = 'order-item';
const PROFILE_URI = 'profile';
const OFFER_SLIDER_URI = 'offer-slider';
const SLIDER_URI = 'slider';
const APP_URL = 'app';
const LANGUAGE_URL = 'language';
const DELIVERY_URL = 'delivery';
const LOCATION_URL = 'location';
const CUSTOMER_URI = 'customer';
const PRODUCTS_GROUP_URI = 'products-group';
const PROMO_URL = 'promo';
const ADMIN_URL = 'admin';
const ROLE_URL = 'role';
const ADDRESS_URI = 'address';
const STORE_URL = 'store';
const REPORT_URI = 'report';
const WORK_TIME_URI = 'work-time';
const NOTIFICATION_URI = 'notification';
const STORE_ITEMS_URL = 'store-item';
const STORE_ITEMS_TRANSACTION_URL = 'store-item-transaction';
const CHAT_MESSAGE = 'chat-message';


export default {
    data() {
        return {
            api_base_link: '/api',
            crud: {
                find: 'find',
                get: 'fetch',
                store: 'store',
                edit: 'edit',
                update: 'update',
                delete: 'delete',
                activate: 'active',
                search: 'search'
            }
        }
    },
    methods: {
        route($routeName, $params = {}, query = {}) {
            let self = this;
            let currentChild = self.endPoints();  // get route function from end points object
            $routeName.split('.').forEach(function ($uri) {
                if (currentChild[$uri] !== undefined)
                    currentChild = currentChild[$uri];  // set child node ( if current node isn't undefined )
            });
            if (currentChild instanceof Function) // check if last node is a function
                return currentChild($params, query); // execute node function

            return {
                url: self.api_base_link,
                method: 'get',
                query
            };
        },
        endPoints() {
            let self = this;
            return {
                dashboard: {
                    fetch: ($params) => {
                        return self.prepareEndPoint('GET', $params, 'home');
                    },
                },
                report: {
                    customers: ($params) => {
                        return self.prepareEndPoint('POST', $params, REPORT_URI, 'customers');
                    },
                    sales: ($params) => {
                        return self.prepareEndPoint('POST', $params, REPORT_URI, 'sales');
                    },
                    purchases: ($params) => {
                        return self.prepareEndPoint('POST', $params, REPORT_URI, 'purchases');
                    },
                    orders: ($params) => {
                        return self.prepareEndPoint('POST', $params, REPORT_URI, 'orders');
                    },
                },
                profile: {
                    country: ($params) => {
                        return self.prepareEndPoint('POST', $params, PROFILE_URI, 'country');
                    },
                },
                notification: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, NOTIFICATION_URI);
                    },
                    latest: ($params) => {
                        return self.prepareEndPoint('GET', $params, NOTIFICATION_URI, 'latest');
                    },
                    send: ($params) => {
                        return self.prepareEndPoint('POST', $params, NOTIFICATION_URI, 'send')
                    },
                    send_notify: ($params) => {
                        return self.prepareEndPoint('POST', $params, NOTIFICATION_URI, 'send-notify')
                    },
                },
                config: {
                    fetch: ($params) => {
                        return self.prepareEndPoint('GET', $params, CONFIG_URI);
                    },
                    update: ($params) => {
                        return self.prepareEndPoint('PUT', $params, CONFIG_URI);
                    },
                    places: ($params) => {
                        return self.prepareEndPoint('GET', $params, CONFIG_URI, 'places');
                    },
                },
                admin: {
                    login: ($params) => {
                        return self.prepareEndPoint('post', $params, 'login')
                    },
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, ADMIN_URL);
                    },
                    user: ($params) => {
                        return self.prepareEndPoint('GET', $params, ADMIN_URL, '?type=user');
                    },
                    country_user: ($params) => {
                        return self.prepareEndPoint('GET', $params, ADMIN_URL, '?type=country_user');
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, ADMIN_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, ADMIN_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ADMIN_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, ADMIN_URL, id);
                    },
                },
                category: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, CATEGORY_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, CATEGORY_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, CATEGORY_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, CATEGORY_URI, id);
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, CATEGORY_URI, id, 'status');
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, CATEGORY_URI, 'delete', 'group');
                    },
                    order: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, CATEGORY_URI, 'order', 'list');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, CATEGORY_URI, id);
                    },
                    subCategoryImport: () => {
                        return self.prepareEndPoint('POST', {}, CATEGORY_URI,'sub-category','import');
                    },
                },
                order_item: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, ORDER_ITEM_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, ORDER_ITEM_URI);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ORDER_ITEM_URI, id);
                    },
                    quantity: (id) => {
                        return self.prepareEndPoint('PATCH', {}, ORDER_ITEM_URI, id, 'quantity');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, ORDER_ITEM_URI, id);
                    },
                },
                order: {
                    previous: ($params) => {
                        return self.prepareEndPoint('GET', $params, ORDER_URI, '?type=previous');
                    },
                    today: ($params) => {
                        return self.prepareEndPoint('GET', $params, ORDER_URI, '?type=today');
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ORDER_URI, id);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, ORDER_URI, id);
                    },
                    tomorrow: ($params) => {
                        return self.prepareEndPoint('GET', $params, ORDER_URI, '?type=tomorrow');
                    },
                    check: (id, barcode) => {
                        return self.prepareEndPoint('PUT', {}, ORDER_URI, 'check', id, barcode);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, ORDER_URI, id);
                    },
                    update_status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, ORDER_URI,'update_status', id);
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, ORDER_URI, 'delete', 'group');
                    },

                },
                feature: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, FEATURE_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, FEATURE_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, FEATURE_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, FEATURE_URI, id);
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, FEATURE_URI, 'delete', 'group');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, FEATURE_URI, id);
                    },
                },
                brand: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, BRAND_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, BRAND_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, BRAND_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, BRAND_URI, id);
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, BRAND_URI, 'delete', 'group');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, BRAND_URI, id);
                    },
                },
                customer: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, CUSTOMER_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, CUSTOMER_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, CUSTOMER_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, CUSTOMER_URI, id);
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, CUSTOMER_URI, 'delete', 'group');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, CUSTOMER_URI, id);
                    },
                },
                item: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, ITEM_URI);
                    },
                    group_items: ($params) => {
                        return self.prepareEndPoint('GET', $params, ITEM_URI, 'group', 'items', $params);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, ITEM_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, ITEM_URI, id);
                    },
                    preview: (id) => {
                        return self.prepareEndPoint('GET', {}, ITEM_URI, id, 'preview');
                    },
                    sub_category: (id) => {
                        return self.prepareEndPoint('GET', {}, ITEM_URI, id, 'sub-category','items');
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ITEM_URI, id);
                    },
                    multi_delete: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, ITEM_URI, 'delete', 'group');
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, ITEM_URI, id, 'status');
                    },
                    order: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, ITEM_URI, 'order', 'list');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, ITEM_URI, id);
                    },
                    update_table: (id) => {
                        return self.prepareEndPoint('PUT', {}, ITEM_URI, 'table',id);
                    },
                    excel_create: () => {
                        return self.prepareEndPoint('POST', {}, ITEM_URI, 'excel_create');
                    },
                    import: () => {
                        return self.prepareEndPoint('POST', {}, ITEM_URI, 'excel','import');
                    },

                },
                sub_category: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, SUB_CATEGORY_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, SUB_CATEGORY_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, SUB_CATEGORY_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, SUB_CATEGORY_URI, id);
                    },
                    order: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, SUB_CATEGORY_URI, 'order', 'list');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, SUB_CATEGORY_URI, id);
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, SUB_CATEGORY_URI, id, 'status');
                    },
                },

                country: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, COUNTRY_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, COUNTRY_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, COUNTRY_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, COUNTRY_URI, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, COUNTRY_URI, id);
                    },
                },
                address: {
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, ADDRESS_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ADDRESS_URI, id);
                    },
                },
                app: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, APP_URL);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, APP_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, APP_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, APP_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, APP_URL, id);
                    },
                },
                piece: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, PIECE_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, PIECE_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, PIECE_URI, id);
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, PIECE_URI, id, 'status');
                    },
                    order: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, PIECE_URI, 'order', 'list');
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, PIECE_URI, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, PIECE_URI, id);
                    },

                },
                piece_item: {
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, PIECE_ITEM_URI);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, PIECE_ITEM_URI, id);
                    },
                    order: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, PIECE_ITEM_URI, 'order', 'list');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, PIECE_ITEM_URI, id);
                    },
                },
                delivery: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, DELIVERY_URL);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, DELIVERY_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, DELIVERY_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, DELIVERY_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, DELIVERY_URL, id);
                    },
                },
                offer_slider: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, OFFER_SLIDER_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, OFFER_SLIDER_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, OFFER_SLIDER_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, OFFER_SLIDER_URI, id);
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, OFFER_SLIDER_URI, id, 'status');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, OFFER_SLIDER_URI, id);
                    },
                },
                slider: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, SLIDER_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, SLIDER_URI);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, SLIDER_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, SLIDER_URI, id);
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, SLIDER_URI, id, 'status');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, SLIDER_URI, id);
                    },
                },
                sliders: {
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, SLIDER_URI, id);
                    },
                },
                language: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, LANGUAGE_URL);
                    },
                },
                location: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, LOCATION_URL);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, LOCATION_URL);
                    },
                    points: (id) => {
                        return self.prepareEndPoint('PUT', {}, LOCATION_URL, id, 'update', 'points');
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, LOCATION_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, LOCATION_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, LOCATION_URL, id);
                    },
                    category_order: (id) => {
                        return self.prepareEndPoint('PATCH', {}, LOCATION_URL, id, 'category', 'order');
                    },
                    reset_times: (id) => {
                        return self.prepareEndPoint('PATCH', {}, LOCATION_URL, id, 'reset', 'times');
                    },
                    working_times: (id) => {
                        return self.prepareEndPoint('GET', {}, LOCATION_URL, id, 'working-times');
                    },
                    status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, LOCATION_URL, id, 'status');
                    },
                },
                store: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, STORE_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, STORE_URL, id);
                    },
                    uplod_random_amount: () => {
                        return self.prepareEndPoint('POST', {}, STORE_URL, 'uploadRandomAmount');
                    },
                    upload_item_price: () => {
                        return self.prepareEndPoint('POST', {}, STORE_URL, 'uploadItemPrice');
                    },




                },
                work_time: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, WORK_TIME_URI);
                    },
                    update_daily: (id) => {
                        return self.prepareEndPoint('PATCH', {}, WORK_TIME_URI, 'daily', id);
                    },
                    update_status: (id) => {
                        return self.prepareEndPoint('PATCH', {}, WORK_TIME_URI, 'status', id);
                    },
                    working_times: ($params) => {
                        return self.prepareEndPoint('PATCH', $params, WORK_TIME_URI, 'today', 'tomorrow');
                    },
                },
                storeItems: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, STORE_ITEMS_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, STORE_ITEMS_URL, id);
                    },
                    store: () => {
                        return self.prepareEndPoint('POST', {}, STORE_ITEMS_URL);
                    },
                    sulalaItemsImport: (id) => {
                        return self.prepareEndPoint('POST', {}, STORE_ITEMS_URL,'sulala-items','import');
                    },


                },
                storeItemTransaction: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, STORE_ITEMS_TRANSACTION_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, STORE_ITEMS_TRANSACTION_URL, id);
                    },
                    store: () => {
                        return self.prepareEndPoint('POST', {}, STORE_ITEMS_TRANSACTION_URL);
                    },
                    transactions: (id, location_id) => {
                        return self.prepareEndPoint('GET', {}, STORE_ITEMS_TRANSACTION_URL, id, location_id);
                    },
                    types: () => {
                        return self.prepareEndPoint('PATCH', {}, STORE_ITEMS_TRANSACTION_URL, 'transactions', 'types');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, STORE_ITEMS_TRANSACTION_URL, id);
                    },
                },
                promo: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, PROMO_URL);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, PROMO_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, PROMO_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, PROMO_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, PROMO_URL, id);
                    },
                },
                role: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, ROLE_URL);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, ROLE_URL);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, ROLE_URL, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, ROLE_URL, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, ROLE_URL, id);
                    },
                },
                chat_message: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, CHAT_MESSAGE);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, CHAT_MESSAGE);
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, CHAT_MESSAGE, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, CHAT_MESSAGE, id);
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, CHAT_MESSAGE, id);
                    },
                    room: () => {
                        return self.prepareEndPoint('PATCH', {}, CHAT_MESSAGE,'room', 'notification');
                    },
                },
                products_group: {
                    index: ($params) => {
                        return self.prepareEndPoint('GET', $params, PRODUCTS_GROUP_URI);
                    },
                    store: ($params) => {
                        return self.prepareEndPoint('POST', $params, PRODUCTS_GROUP_URI);
                    },
                    add_products: (id) => {
                        return self.prepareEndPoint('POST', {}, PRODUCTS_GROUP_URI, id, 'products', 'add');
                    },
                    find: (id) => {
                        return self.prepareEndPoint('GET', {}, PRODUCTS_GROUP_URI, id);
                    },
                    update: (id) => {
                        return self.prepareEndPoint('PUT', {}, PRODUCTS_GROUP_URI, id);
                    },
                    order: (id) => {
                        return self.prepareEndPoint('PATCH', {}, PRODUCTS_GROUP_URI, id, 'order');
                    },
                    delete: (id) => {
                        return self.prepareEndPoint('DELETE', {}, PRODUCTS_GROUP_URI, id);
                    },
                },


            }
        },
        prepareEndPoint($method, $params, ...args) {
            let url = API_URL;
            args.forEach(function (object) {  // for each on dynamic parameters
                Object.keys($params).forEach(function (item) {
                    if (object === item)
                        object = $params[item];    // replace route params by keys from the end point
                });
                url += '/' + object; // concatenate new uri
            });
            return {
                method: $method, // set method from end point object
                url: url
            };
        },
    },
}
