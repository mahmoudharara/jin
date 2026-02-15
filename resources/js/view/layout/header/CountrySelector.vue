<template>
    <v-row justify="center">
        <v-dialog v-model="dialog" scrollable max-width="300px">
            <template v-slot:activator="{ on }">
                <div class="topbar-item  m-4" @click="dialog = !dialog" data-toggle="dropdown"
                     data-offset="10px,0px">
                    <div class="btn font-weight-bolder btn-sm btn-light-success px-5">
                        {{currentCountryName}}
                    </div>
                </div>
            </template>
            <v-card>
                <v-card-title>{{__trans('select_country')}}</v-card-title>
                <v-divider></v-divider>
                <v-card-text style="height: 300px;">
                    <v-radio-group v-model="selected_country" column>
                        <v-radio v-for="(country , index) in countries" :key="`radio_country_${index}`"
                                 :label="country.locale_name" :value="country.id"></v-radio>
                    </v-radio-group>
                </v-card-text>
                <v-divider></v-divider>
                <v-card-actions>
                    <v-btn color="blue darken-1" text @click="dialog = false">{{__trans('close')}}</v-btn>
                    <v-btn :loading="loading" color="blue darken-1" text @click="setNewCountry">
                        {{__trans('submit')}}
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>
<style lang="scss">
    @import "~vuetify/dist/vuetify.css";

    .theme--light.v-application {
        background: transparent !important;
    }

    .v-application code {
        box-shadow: none !important;
    }
</style>

<script>
    import {mapActions, mapMutations, mapState} from "vuex";

    import general from "../../../config/general"

    export default {
        name: "CountrySelector",
        data() {
            return {
                selected_country: parseInt(localStorage.getItem('country')),
                dialog: false,
                loading: false,
                locale: localStorage.getItem('language'),
            }
        },
        created() {
            if (!this.locale)
                this.locale = general.default_language;

        },
        mounted() {
            let _this = this;
            _this.getCountries();
            _this.$root.$on('language-changed', function (language) {
                _this.locale = language.locale;
            });
        },
        methods: {
            getCurrentCountryDeliveryType (currentCountry) {
                let _this = this;
                let current_country= _.find(_this.countries, function (country) {
                    return country.id == currentCountry;
                });
                return current_country.delivery_type ?? 'times';
            },
            setNewCountry() {
                let _this = this;

                _this.loading = true;
                _this.request(
                    _this.route('profile.country'),
                    {
                        country: _this.selected_country
                    },
                    function ({data}) {

                        _this.dialog = false;
                        _this.loading = false;
                        // let deliveryType= ;

                        localStorage.setItem('country', _this.selected_country);
                        localStorage.setItem('app_id', data.data.app_id);
                        localStorage.setItem('delivery_type',_this.getCurrentCountryDeliveryType(_this.selected_country));
                        _this.setCurrentCountry(_this.selected_country);
                        // _this.setCurrentCountryDeliveryType(deliveryType);
                        _this.setCurrentApp( data.data.app_id);

                        _this.$root.$emit('country-changed', _this.selected_country);
                        // _this.__showToast('success', data.message);


                    },
                    function ({data}) {
                        // _this.__showToast('success', data.message);
                    },
                    function () {
                        _this.loading = false;
                    }
                );
            },
            ...mapActions('setting', ['getCountries']),
            ...mapMutations('setting', ['setCurrentCountry','setCurrentApp'])
        },
        computed: {
            currentCountry: function () {
                let _this = this;
                return _.find(_this.countries, function (country) {
                    return country.id == _this.current_country;
                });
            },

            currentCountryName: function () {
                if (this.currentCountry && this.currentCountry[this.name_attribute])
                    return this.currentCountry[this.name_attribute];

                return this.currentCountry && this.currentCountry.locale_name ? this.currentCountry.locale_name : this.__trans('choose_country')
            },
            name_attribute: function () {
                return `name_${this.locale}`;
            },
            ...mapState({
                countries: state => state.setting.countries ? state.setting.countries : [],
                current_country: state => state.setting.current_country ? state.setting.current_country : localStorage.getItem('country'),
                current_locale: state => state.setting.current_locale ? state.setting.current_locale : localStorage.getItem('language'),
            }),
        },
        watch: {
            current_country: function (newVal) {
                this.selected_country = newVal;
            },

        }

    }
</script>

<style scoped>

</style>
