import request from "../../../mixins/request";
import endPoints from "../../../mixins/endPoints";


const state = {
    languages: [],
    // system_languages: [],
    // default_language: {},
    // current_language: 'en',
    // constants: [],
    // currencies: [],
    // cities: [],
    current_locale: localStorage.getItem("language"),
    countries: [],
    categories: [],
    locations: [],
    current_country: parseInt(localStorage.getItem('country')),
    current_app: parseInt(localStorage.getItem('app_id')),
};

// getters
const getters = {
    getLanguages: (state) => {
        return state.languages;
    },
    filterConstantsByKey: (state, params) => {
        console.log('state.constants', state.constants);
        return state.constants;
    },
    getCities: (state, params) => {
        console.log('state.cities', state.cities)
        return state.cities;
    },
    getCountries: (state, params) => {
        return state.countries;
    },
    getCategories: (state) => {
        return state.categories;
    },
    getCurrencies: (state) => {
        return state.currencies;
    },
    // getCurrentCountry: (state) => {
    //    return  _.find(state.countries, function (country) {
    //         return country.id ==
    //     })
    // },
    getLocations: (state) => {
        return state.locations;
    },
};
// import languages from '../../lang/languages'
// actions
const actions = {
    // loadSystemLanguages: ({commit}) => {
    //     commit('setSystemLanguages', languages);
    // },
    // getLanguages: ({commit}) => {
    //     let self = this;
    //     return api.makeRequest(
    //         'GET',
    //         api.routes.fetchLanguages(),
    //         {},
    //         function (response) {
    //             if (response.data.status === 200) {
    //                 commit('setLanguages', response.data.data);
    //                 let language = response.data.data.filter(function (object) {
    //                     return object.is_default;
    //                 });
    //                 if (language.length > 0)
    //                     commit('setDefaultLanguage', language[0]);
    //             }
    //         },
    //         function (xhr) {
    //             console.log('Error in fetch languages')
    //         });
    // },
    getLanguages: ({commit}) => {
        request.methods.request(
            endPoints.methods.route('language.index'),
            {
                params: {
                    no_pagination: true
                }
            }, function ({data}) {
                if (data.status)
                    commit('setLanguages', data.data);
            },

            function (xhr) {

            },
        )
    },
    // getConstants({commit}, params) {
    //     return api.makeRequest(
    //         'GET',
    //         api.routes.fetchConstants(),
    //         {
    //             params: {
    //                 per_page: 10000,
    //                 default: true,
    //                 is_parent: 1,
    //                 ...params
    //             }
    //         },
    //         function (response) {
    //             if (response.data.status === 200)
    //                 commit('setConstants', response.data.data.data);
    //         },
    //         function (xhr) {
    //             console.log('Error in fetch Constants')
    //         });
    // },
    getCategories({commit}) {

        request.methods.request(
            endPoints.methods.route('category.index'),
            {
                params: {
                    no_pagination: true
                }
            },
            function ({data}) {
                if (data.status)
                    commit('setCategories', data.data);
            },
            function (xhr) {

            },
        )
    },
    getCountries({state, commit}) {

        // if (state.countries && state.countries.length > 0)
        //     return;


        request.methods.request(
            endPoints.methods.route('country.index'),
            {
                params: {
                    no_pagination: true
                }
            },
            function ({data}) {
                if (data.status)
                    commit('setCountries', data.data);
            },
            function (xhr) {

            },
        )
    },
    getLocations({state, commit}) {
        // if (state.countries && state.countries.length > 0)
        //     return;

        request.methods.request(
            endPoints.methods.route('location.index'),
            {
                params: {
                    no_pagination: true
                }
            },
            function ({data}) {
                console.log('status1',data.status)
                if (data.status)
                    console.log('data1',data.data)
                    commit('setLocations', data.data);
            },
            function (xhr) {

            },
        )
    },
    // getCurrencies: ({commit}, params) => {
    //     return api.makeRequest(
    //         'GET',
    //         api.routes.fetchCurrencies(),
    //         {
    //             params: {
    //                 per_page: 100,
    //                 is_parent: 1,
    //                 ...params
    //             }
    //         },
    //         function (response) {
    //             if (response.data.status === 200)
    //                 commit('setCurrencies', response.data.data);
    //             Bus.$emit('getCurrencies', response.data);
    //         },
    //         function (xhr) {
    //             console.log('Error in fetch Constants')
    //         });
    // },
    // getCountries: ({commit}, params) => {
    //     return api.makeRequest(
    //         'GET',
    //         api.routes.settings.countries.fetch(),
    //         {
    //             params: {
    //                 per_page: 300,
    //                 is_parent: 1,
    //                 ...params
    //             }
    //         },
    //         function (response) {
    //             if (response.data.status === 200)
    //                 commit('setCountries', response.data.data.data);
    //             Bus.$emit('getCountries', response.data);
    //
    //         },
    //         function (xhr) {
    //             console.log('Error in fetch Constants')
    //         });
    // },
};

// mutations
const mutations = {
    setCurrentCountry: (state, current_country) => {
        state.current_country = current_country;
    },

    setCurrentCountryDeliveryType: (state, delivery_type) => {
        state.delivery_type = delivery_type;
    },
    setCurrentApp: (state, current_app) => {
        state.current_app = current_app;
    },
    setSystemLanguages: (state, languages) => {
        state.system_languages = languages;
    },
    setLanguages: (state, languages) => {
        state.languages = languages;
    },
    setDefaultLanguage: (state, language) => {
        state.default_language = language;
    },
    setConstants: (state, constants) => {
        state.constants = constants;
    },
    setCurrencies: (state, currencies) => {
        state.currencies = currencies;
    },
    setCountries: (state, countries) => {

        state.countries = countries;
    },
    setCities: (state, cities) => {
        state.cities = cities;
    },
    setCategories: (state, categories) => {
        state.categories = categories;
    },
    setLocations: (state, locations) => {
        state.locations = locations;
    },
    setTemp: (state, temp) => {
        state.temp = temp;
    },
};
export default {
    namespaced: true,
    state,
    getters,
    actions,
    mutations
};
