(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[248],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js&":
/*!***********************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js& ***!
  \***********************************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var vuex__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! vuex */ "./node_modules/vuex/dist/vuex.esm.js");
function ownKeys(object, enumerableOnly) { var keys = Object.keys(object); if (Object.getOwnPropertySymbols) { var symbols = Object.getOwnPropertySymbols(object); if (enumerableOnly) symbols = symbols.filter(function (sym) { return Object.getOwnPropertyDescriptor(object, sym).enumerable; }); keys.push.apply(keys, symbols); } return keys; }

function _objectSpread(target) { for (var i = 1; i < arguments.length; i++) { var source = arguments[i] != null ? arguments[i] : {}; if (i % 2) { ownKeys(Object(source), true).forEach(function (key) { _defineProperty(target, key, source[key]); }); } else if (Object.getOwnPropertyDescriptors) { Object.defineProperties(target, Object.getOwnPropertyDescriptors(source)); } else { ownKeys(Object(source)).forEach(function (key) { Object.defineProperty(target, key, Object.getOwnPropertyDescriptor(source, key)); }); } } return target; }

function _defineProperty(obj, key, value) { if (key in obj) { Object.defineProperty(obj, key, { value: value, enumerable: true, configurable: true, writable: true }); } else { obj[key] = value; } return obj; }

//
//
//
//
//
//
//
//
//
//
//
//
//

/* harmony default export */ __webpack_exports__["default"] = ({
  name: "select",
  props: {
    attributes: {
      required: false,
      type: Object
    }
  },
  data: function data() {
    return {
      options_: [],
      localAttributes_: this.attributes,
      selectValue: null
    };
  },
  methods: _objectSpread({
    onChange: function onChange(event, attributes) {
      this.$emit('input', this.selectValue, attributes);
    },
    optionsHandler: function optionsHandler() {
      console.log('attributes', this.attributes);
      var endPoint = this.attributes.options;

      if (endPoint.vuex) {
        this.loadVuex();
      }
    },
    loadVuex: function loadVuex(options) {
      if (options.end_point) {
        this[options.end_point]();
      } // eval('this.' + options.end_point + '()');
      // console.log('statess', this.$store.state.setting.constants)


      var result = this.$store.getters[options.getter]; //eval('this.$store.getters["' + options.getter + '"]');

      console.log('resultOfSelect', result);
      if (!options.condition) return result;
      return result.filter(function (item) {
        var condition = options.condition.replace('{item}', 'item'); // console.log('item.parent_id', item.parent_id)

        if (item.hasOwnProperty('parent_id')) return eval(condition) && item.parent_id !== null;else return eval(condition);
      });
    },
    loadBackEndOptions: function loadBackEndOptions(options) {
      var link = this.route(this.__endPoint.route);
      var params = {
        params: this.__endPoint.params
      };
      this.request(link, params, function (_ref) {
        var data = _ref.data;
        var options_ = data.data;

        if (!(data.data instanceof Array)) {
          options_ = data.data.data;
        }

        this.options_ = options_; // if (options.condition) {
        //     this.options_ = options_.filter((item) => {
        //         let condition = options.condition.replace('{item}', 'item')
        //         if (item.hasOwnProperty('parent_id'))
        //             return eval(condition) && item.parent_id !== null;
        //         else
        //             return eval(condition)
        //
        //     })
        // }
        // if (this.__attributes.field_text)
        //     this.optionText = this.__attributes.field_text
      }.bind(this));
    }
  }, Object(vuex__WEBPACK_IMPORTED_MODULE_0__["mapActions"])('setting', ['getCountries', 'fetchCities', 'getConstants'])),
  created: function created() {
    // this.getConstants();
    var options = this.__attributes.options;

    if (this.vueX) {
      this.options_ = this.loadVuex(options);
      return;
    }

    if (this.__endPoint) {
      this.loadBackEndOptions();
      return;
    }

    this.options_ = options; // console.log('routess', this.attributes)
    // this.route('',);
  },
  mounted: function mounted() {
    console.log('attributes', this.attributes);

    var _this = this;

    this.$root.$on('form-changes', function (model, value) {
      if (model !== _this.attributes.filter_name) return;
      _this.selectValue = value;

      _this.$emit('input', _this.selectValue, _this.attributes);
    });
  },
  computed: {
    optionValue: function optionValue() {
      return this.attributes.options && this.attributes.options.value ? this.attributes.options.value : 'id';
    },
    optionText: function optionText() {
      return this.__attributes.field_text ? this.__attributes.field_text : 'locale_name';
    },
    vueX: function vueX() {
      return this.attributes && this.attributes.vuex ? this.attributes.vuex : null;
    },
    __endPoint: function __endPoint() {
      return this.__attributes && this.__attributes.end_point ? this.__attributes.end_point : null;
    },
    __attributes: function __attributes() {
      return this.attributes.attributes ? _objectSpread({}, this.attributes.attributes) : {};
    },
    componentAttributes: function componentAttributes() {
      return _objectSpread({
        component: 'tree',
        model: this.attributes.filter_name,
        label: this.attributes.label,
        option_name: 'text',
        option_value: 'id',
        options: this.computedOptions,
        multiple: false
      }, this.attributes);
    },
    computedOptions: function computedOptions() {
      var _this = this;

      var options = [];

      _.map(this.options_, function (option) {
        options.push({
          id: option[_this.optionValue],
          text: _this.__trans(option[_this.optionText])
        });
      });

      return options;
    }
  },
  watch: {
    selectValue: function selectValue(val, oldVal) {
      this.$emit('input', val, this.attributes);
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true&":
/*!***************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true& ***!
  \***************************************************************************************************************************************************************************************************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "render", function() { return render; });
/* harmony export (binding) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return staticRenderFns; });
var render = function() {
  var _vm = this
  var _h = _vm.$createElement
  var _c = _vm._self._c || _h
  return _c("tree-field", {
    attrs: { "old-value": {}, properties: _vm.componentAttributes }
  })
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/datatable/fields/FilterSelect.vue":
/*!*******************************************************************!*\
  !*** ./resources/js/components/datatable/fields/FilterSelect.vue ***!
  \*******************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./FilterSelect.vue?vue&type=template&id=649b7064&scoped=true& */ "./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true&");
/* harmony import */ var _FilterSelect_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./FilterSelect.vue?vue&type=script&lang=js& */ "./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _FilterSelect_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"],
  _FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  "649b7064",
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/datatable/fields/FilterSelect.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js&":
/*!********************************************************************************************!*\
  !*** ./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js& ***!
  \********************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FilterSelect_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./FilterSelect.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FilterSelect_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true&":
/*!**************************************************************************************************************!*\
  !*** ./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true& ***!
  \**************************************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./FilterSelect.vue?vue&type=template&id=649b7064&scoped=true& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/datatable/fields/FilterSelect.vue?vue&type=template&id=649b7064&scoped=true&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_FilterSelect_vue_vue_type_template_id_649b7064_scoped_true___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);