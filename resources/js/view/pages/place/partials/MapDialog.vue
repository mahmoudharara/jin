<template>
    <v-dialog v-model="dialog" fullscreen hide-overlay transition="dialog-bottom-transition">
        <v-card>
            <v-toolbar dark color="error">
                <v-btn icon dark @click="dialog = false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                <v-toolbar-title>{{__trans('assign_places_map')}}</v-toolbar-title>
                <v-spacer></v-spacer>
                <v-toolbar-items>
                    <!--<v-btn dark text @click="deletePoints">{{__trans('delete_points')}}</v-btn>-->
                    <v-btn dark text :loading="is_save_loading" @click="__save">{{__trans('submit')}}</v-btn>
                </v-toolbar-items>
            </v-toolbar>

            <div class="row">
                <div class="col-md-12">
                    <div class="card card-custom card-stretch gutter-b">
                        <!--begin::Header-->
                        <!--<div class="card-header border-0 pt-6 mb-2">-->
                        <!--<h3 class="card-title align-items-start flex-column">-->
                        <!--<span class="card-label font-weight-bold font-size-h4 text-dark-75 mb-3">{{__trans('categories_order')}}</span>-->
                        <!--</h3>-->
                        <!--<div class="card-toolbar">-->
                        <!--</div>-->
                        <!--</div>-->
                        <!--end::Header-->
                        <!--begin::Body-->
                        <div class="card-body pt-2">
                            <vMap ref="locationMap" :mapConfig="mapConfig"
                                  container-style="position: inherit !important;width: 100% !important;"
                                  height="500px"></vMap>
                            <!--<google-map id="places_map" ref="Map">-->
                            <!--<google-map-marker-->
                            <!--:key="index"-->
                            <!--v-for="(infowindow, index) in infoWindowList"-->
                            <!--:position="infowindow.position"-->
                            <!--@click="toggleInfoWindow(infowindow)"-->
                            <!--&gt;</google-map-marker>-->
                            <!--<google-map-infowindow-->
                            <!--:position="infoWindowContext.position"-->
                            <!--:show.sync="showInfo"-->
                            <!--:options="{maxWidth: 300}"-->
                            <!--@info-window-clicked="infoClicked"-->
                            <!--&gt;-->
                            <!--<h4>{{infoWindowContext.title}}</h4>-->
                            <!--<p>{{infoWindowContext.description}}</p>-->
                            <!--</google-map-infowindow>-->
                            <!--</google-map>-->
                        </div>
                        <!--end::Body-->
                    </div>
                </div>
            </div>
        </v-card>
    </v-dialog>
</template>

<script>
    import draggableList from '../../../../components/draggable/List'
    import Map from '../../../../components/Map'

    export default {
        name: "MapDialog",
        components: {
            'draggable-list': draggableList,
            'vMap': Map
        },
        props: {
            show: {
                required: false,
                default: false
            },
            data: {
                required: false,
                default: null
            }
        },
        data() {
            return {
                barcode: ' ',
                mapConfig: [
                    -34.397,
                    150.644,
                    {zoom: 8},
                    []
                ],
                item: null,
                selected: null,
                items: [],
                is_save_loading: false,
                dialog: false,
                loading: false,
                showInfo: false,
                locations: [],
                infoWindowContext: {
                    position: {
                        lat: 44.2899,
                        lng: 11.8774
                    },
                    zoom: 4
                },
                infoWindowList: [],
            }
        },
        methods: {
            __fetch(item) {
                let _this = this;
                item = item || _this.data;
                _this.loading = true;
                _this.request(
                    _this.route('location.find', _this.data.id),
                    {},
                    function ({data}) {
                        _this.locations = data.data.locations;
                        if (_this.locations && _this.locations.length > 0) {
                            let point = _this.locations[0];
                            _this.mapConfig = [point.lat, point.lng, {zoom: 8}, [], _this.locations];
                            console.log('mapConfig', _this.mapConfig);
                        } else {
                            let coordinates = data.extra && data.extra.lat ? {
                                lat: parseFloat(data.extra.lat),
                                lng: parseFloat(data.extra.lng),
                            } : {lat: -34.397, lng: 150.644};
                            _this.mapConfig = [
                                coordinates.lat,
                                coordinates.lng,
                                {zoom: 8},
                                [],
                                _.fill(Array(2), coordinates)
                            ];
                            console.log('_this.mapConfig', _this.mapConfig, data.extra);

                        }

                    },
                    function () {

                    },
                    function () {
                        _this.loading = false;
                    }
                )
            },
            checkEnd(event, list, resource) {
                let _this = this;
                _this.loading = true;
                _this.request(
                    _this.route(`location.category_order`, _this.data.id),
                    {
                        list
                    },
                    function ({data}) {

                    },
                    function ({data}) {

                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            deletePoints() {
                if (!this.$refs.locationMap || !this.$refs.locationMap.bermudaTriangle)
                    return;

            },
            __save() {
                let _this = this;
                _this.is_save_loading = true;
                _this.request(
                    _this.route('location.points', _this.data.id),
                    {points: _this.points},
                    function ({data}) {
                        _this.dialog = false;
                    },
                    function () {

                    },
                    function () {
                        _this.is_save_loading = false
                    }
                );
            },
            toggleInfoWindow(context) {
                this.infoWIndowContext = context
                this.showInfo = true
            },
            infoClicked(context) {
                console.log(context)
            },
        },
        computed: {
            points() {
                if (!this.$refs.locationMap || !this.$refs.locationMap.bermudaTriangle)
                    return [];

                let latsLong = [];
                let vertices = this.$refs.locationMap.bermudaTriangle.getPath();
                for (var i = 0; i < vertices.getLength(); i++) {
                    var xy = vertices.getAt(i);
                    latsLong.push(xy.lat() + ',' + xy.lng());
                }
                return latsLong;
            }
        },
        watch: {
            show: function (newVal) {
                this.dialog = newVal;
                if (newVal)
                    this.__fetch();
            },
            dialog: function (newVal) {
                if (!newVal)
                    this.$emit('close', newVal);
            }
        }
    };
</script>
<style>
    div#places_map {
        position: absolute !important;
        width: 100%;
        height: 100vh !important;
    }
</style>
