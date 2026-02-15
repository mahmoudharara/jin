import {firebaseDB} from "../plugins/firebase";
import {route} from "../mixins";

export default {
    mixins: [route],
    data() {
        let _this = this;
        return {
            viewDialog: false,
            barcodeDialog: false,
            order: null,
            filters: [
                {
                    component: 'tree',
                    model: 'delivery_status',
                    label: 'delivery_status',
                    option_name: 'text',
                    option_value: 'id',
                    "search-nested": true,
                    multiple: false,
                    translated_labels: true,
                    options: [
                        {
                            id: 0,
                            text: 'orders_remaining'
                        },
                        {
                            id: 1,
                            text: 'orders_in_progress'
                        },
                        {
                            id: 2,
                            text: 'orders_in_delivered'
                        },
                        {
                            id: 3,
                            text: 'orders_delivered'
                        },
                    ],
                    rules: {
                        required: true,
                    },
                },
                {
                    component: 'tree',
                    model: 'place_id',
                    label: 'location.name',
                    option_name: 'locale_name',
                    "search-nested": true,
                    multiple: false,
                    endPoint: {route: 'location.index', params: {no_pagination: true}}
                },

                {
                    component: 'tree',
                    model: 'time_id',
                    label: 'order_time',
                    option_name: 'work_time',
                    "search-nested": true,
                    filter: function (options, context) {
                        return _.filter(options, function (option) {
                            return context.$route.query && option.location_id === parseInt(context.$route.query.place_id);
                        })
                    },
                    multiple: false,
                    endPoint: {
                        route: 'work_time.index',
                        params: {
                            no_pagination: true,
                            work_time_type: (this.$route.name).toString().includes('today') ? 2 : 1
                        }


                }
        }

            ]
        }
    },
    mounted() {
        let _this = this;

        firebaseDB.ref('orders').on('value', (snapshot) => {
            const data = snapshot.val();
            console.log('on firebase', data);
            _this.datatableRef.fetch();
        });
        _this.$root.$on('form-changes', function (model, value) {
            if (!model.includes('filter_')) return;

            let newQuery = {};
            newQuery[model.replace('filter_', '')] = value;
            _this.pushQuery(newQuery);
        });


        console.log('firebaseDB', firebaseDB.ref('orders'));
        _this.onActionClick('print', function (row, action) {
            var language = localStorage.getItem('language') ?? 'ar';
            var baseurl = window.location.origin;
            var printWindow = window.open(baseurl + '/api/admin/order/print/' + row.id + '?language=' + language, 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
            printWindow.addEventListener('load', function () {
                printWindow.print();

            }, true);
            console.log(baseurl)
        });
        _this.onActionClick('barcode', function (row, action) {
            _this.order = row;
            _this.barcodeDialog = !_this.barcodeDialog;
        });
        _this.onActionClick('view', function (row, action) {
            _this.order = row;
            _this.viewDialog = !_this.viewDialog;
        });

        // _this.infoWIndowContext.position = {
        //     lat: 44.2899,
        //     lng: 11.8774
        // }
        // let _this = this;


    },
    methods: {
        onCreate() {

        },
        printExternalSingle(id) {

            // var baseurl = '{{ env('SYSTEM_URL') }}';
            // var printWindow = window.open(baseurl + 'printBilling/' + id+"?contry_id={{ auth()->user()->current_country }}", 'Print', 'left=200, top=50, width=650, height=800, toolbar=0, resizable=0');
            // printWindow.addEventListener('load', function () {
            //     printWindow.print();
            //     // printWindow.close();
            // }, true);
            // console.log('https://stat.testarapeak.com/printBilling/'+id +'/'+rewared);
        }

    },
    computed: {
        datatableRef() {
            if (this.$refs.order_datatable)
                return this.$refs.order_datatable;
            return {};
        },
        computedFilters() {


            return _.map(this.filters, function (filter) {
                let newFilter = JSON.parse(JSON.stringify(filter));
                newFilter.model = `filter_${filter.model}`;
                newFilter.filter = filter.filter;
                return newFilter;
            })
        }
    },
    watch: {

        '$route.query': {
            // This will let Vue know to look inside the array
            deep: true,

            // We have to move our method to a handler field
            handler: function () {
                if (this.datatableRef && this.datatableRef.fetch instanceof Function)
                    this.datatableRef.fetch();

            }
        },
        'computedFilters':{
            deep: true,
            immediate: true,
        }


    }
}
