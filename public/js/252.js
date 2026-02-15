(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[252],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js&":
/*!****************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js& ***!
  \****************************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _mixins_fields__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../../mixins/fields */ "./resources/js/mixins/fields.js");
//
//
//
//
//

/* harmony default export */ __webpack_exports__["default"] = ({
  name: "ImageField",
  mixins: [_mixins_fields__WEBPACK_IMPORTED_MODULE_0__["input"]],
  data: function data() {
    return {
      image_url: ''
    };
  },
  props: {
    is_base64: {
      required: false,
      "default": true
    },
    properties: {
      required: true
    },
    validation: {
      required: false
    },
    oldValue: {
      required: true
    }
  },
  methods: {
    onInputCreated: function onInputCreated() {// this.image_url = this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`];
      // console.log('image watcher 2 ', this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`]);
      // if (this.properties.multiLang && this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`])
      //     this.image_url = this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`];
      // else
      //     this.image_url = (this.oldValue[this.properties.image_url_option]) ? this.oldValue[this.properties.image_url_option] : ''
    },
    uploaded: function uploaded(file) {
      var _this = this;

      if (this.is_base64) {
        var reader = new FileReader();

        reader.onloadend = function () {
          _this.$commit(reader.result);
        };

        reader.readAsDataURL(file);
      } else {
        _this.$commit(file);
      }
    }
  },
  computed: {
    image: function image() {
      // console.log('imageeeeee', this.oldValue[`${this.properties.image_url_option}_${this.properties.locale}`]);
      if (this.oldValue && this.properties.multiLang && this.oldValue["".concat(this.properties.image_url_option, "_").concat(this.properties.locale)]) return this.oldValue["".concat(this.properties.image_url_option, "_").concat(this.properties.locale)];
      return this.oldValue && this.oldValue[this.properties.image_url_option] ? this.oldValue[this.properties.image_url_option] : '';
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815&":
/*!********************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************/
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
  return _c("image-holder", {
    staticClass: "custom-image",
    attrs: { image: _vm.image, styleAttribute: _vm.properties.styleAttribute },
    on: { uploaded: _vm.uploaded }
  })
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/form/fields/ImageField.vue":
/*!************************************************************!*\
  !*** ./resources/js/components/form/fields/ImageField.vue ***!
  \************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./ImageField.vue?vue&type=template&id=5e35f815& */ "./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815&");
/* harmony import */ var _ImageField_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./ImageField.vue?vue&type=script&lang=js& */ "./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _ImageField_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__["render"],
  _ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/form/fields/ImageField.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js&":
/*!*************************************************************************************!*\
  !*** ./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js& ***!
  \*************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ImageField_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ImageField.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/fields/ImageField.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ImageField_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815&":
/*!*******************************************************************************************!*\
  !*** ./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815& ***!
  \*******************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./ImageField.vue?vue&type=template&id=5e35f815& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/fields/ImageField.vue?vue&type=template&id=5e35f815&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_ImageField_vue_vue_type_template_id_5e35f815___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);