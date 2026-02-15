<template>
    <div class="google-map-container" :style="containerStyle">
        <div class="google-map" ref="googleMap" :style="`height: ${height}  !important;`"></div>
        <template v-if="Boolean(this.google) && Boolean(this.map)">
            <slot :google="google" :map="map"/>
        </template>
    </div>
</template>

<script>

    import GoogleMapsApiLoader from 'google-maps-api-loader'

    const DEFAULT_LAT = -34.397;
    const DEFAULT_LONG = 150.644;
    const GOOGLE_MAP_API_KEY = 'AIzaSyB5O6q-xeoIma6Hd8p9flxWD8k2Wq_M9SE';
    export default {
        name: "Map",
        props:
            {
                containerStyle: {
                    required: false,
                    default: ''
                },
                height: {
                    required: false,
                    default: '500px'
                },
                mapConfig: {
                    required: false,
                    default: []
                },
                // apiKey: String,
            }
        ,

        data() {
            return {
                google: null,
                map: null,
                loading: true,
                apiKey: GOOGLE_MAP_API_KEY,
                markers: [],
                DEFAULT_OPTIONS: {
                    zoom: 8
                },
                points: [],
                bermudaTriangle: null

            }
        }
        ,
        created() {

        },
        async mounted() {
            const googleMapApi = await GoogleMapsApiLoader({
                apiKey: this.apiKey
            });
            this.google = googleMapApi;
            this.initializeMap(...this.mapConfig);
            this.loading = false;
            this.addPolygon();
        },
        methods: {
            addMarker(latitude = DEFAULT_LAT, longitude = DEFAULT_LONG, options = {}) {
                var latlng = new this.google.maps.LatLng(latitude, longitude);
                this.markers.push(new this.google.maps.Marker({
                    position: latlng,
                    map: this.map,
                    ...options
                }));
            },
            removeMarkers() {
                let _this = this;
                _.forEach(_this.markers, function (marker) {
                    marker.setMap(null);
                })
            },
            setPosition(latitude = DEFAULT_LAT, longitude = DEFAULT_LONG) {
                var position = new this.google.maps.LatLng(latitude, longitude);
                this.map.setCenter(position);
            },
            initializeMap(latitude = DEFAULT_LAT, longitude = DEFAULT_LONG, options = {}, markers = [], points = []) {
                console.log('initializeMap', latitude, longitude, options, markers, points);
                let _this = this;
                var latlng = new this.google.maps.LatLng(latitude, longitude);
                options = options || this.DEFAULT_OPTIONS;
                var myOptions = {
                    center: latlng,
                    mapTypeId: this.google.maps.MapTypeId.ROADMAP,
                    ...options
                };
                const mapContainer = this.$refs.googleMap
                this.map = new this.google.maps.Map(
                    mapContainer, myOptions
                );
                _.forEach(markers, function (marker) {
                    _this.addMarker(...marker);
                });

                console.log('addPolygon', points);
                if (points && points.length > 0)
                    _this.addPolygon(points)
            },
            addPolygon(points) {
                // Construct the polygon.
                let _this = this;
                _this.points = [];
                console.log('addPolygon', points);
                _.forEach(points, function (point) {
                    _this.points.push(new _this.google.maps.LatLng(point.lat, point.lng))
                });
                _this.bermudaTriangle = new this.google.maps.Polygon({
                    paths: _this.points,
                    strokeColor: '#FF0000',
                    strokeOpacity: 0.8,
                    strokeWeight: 2,
                    fillColor: '#FF0000',
                    fillOpacity: 0.35,
                    editable: true,
                    draggable: true,
                });
                _this.bermudaTriangle.setMap(this.map);
            },

        },
        watch: {
            mapConfig: function (newVal) {
                this.initializeMap(...newVal);
            }
        }
    }
</script>


<style>

    .google-map-container {
        position: absolute !important;
        width: 77% !important;
    }

    /*.google-map div {*/
    /*position: relative !important;*/
    /*height: 200px !important;*/
    /*}*/
</style>
