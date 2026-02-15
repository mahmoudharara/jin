(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[223],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=script&lang=js&":
/*!***************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/Form.vue?vue&type=script&lang=js& ***!
  \***************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _core_config_languages__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ../../core/config/languages */ "./resources/js/core/config/languages.json");
var _core_config_languages__WEBPACK_IMPORTED_MODULE_0___namespace = /*#__PURE__*/__webpack_require__.t(/*! ../../core/config/languages */ "./resources/js/core/config/languages.json", 1);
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
//
//

/* harmony default export */ __webpack_exports__["default"] = ({
  name: "Form",
  props: {
    inputsContainerClass: {
      required: false,
      "default": 'basic-form-container'
    },
    hideButtons: {
      required: false,
      "default": false
    },
    actionsClass: {
      required: false,
      "default": ''
    },
    submitBtnText: {
      required: false,
      "default": 'submit'
    },
    valid: {
      required: false,
      "default": true
    },
    deleteBtn: {
      required: false
    },
    resetBtn: {
      required: false,
      "default": true
    },
    formClass: {
      "default": 'row'
    },
    inputs: {
      required: false,
      "default": []
    },
    oldValue: {
      required: false,
      "default": {}
    },
    submit_loading: {
      required: false,
      "default": false
    },
    showActions: {
      required: false,
      "default": true
    },
    is_edit: {
      required: false,
      "default": false
    },
    isModal: {
      required: false,
      "default": false
    },
    hasMultiLang: true
  },
  data: function data() {
    return {
      languages: _core_config_languages__WEBPACK_IMPORTED_MODULE_0__,
      form: {},
      modalKey: 1,
      component: {}
    };
  },
  mounted: function mounted() {
    console.log('old form', this.oldValue);
    console.log('observer', this.$refs.observer);
    console.log('multiLang', this.multiLang);
  },
  watch: {
    'oldValue': {
      handler: function handler(val, oldVal) {// console.log('form group ', val)
      },
      deep: true
    },
    'inputs': {
      handler: function handler(val, oldVal) {
        // this.update(val)
        // console.error('formupdatesValue', val)
        this.filterForm(val);
      },
      deep: true
    }
  },
  computed: {
    languagesInputs: function languagesInputs() {
      var _this = this;

      return _.filter(this.inputs, function (input) {
        return input.multiLang;
      });
    },
    basicInputs: function basicInputs() {
      return _.filter(this.inputs, function (input) {
        return !input.multiLang;
      });
    }
  },
  methods: {
    __parseLanguageInput: function __parseLanguageInput(input, language) {
      var newInput = Object.assign({}, input);
      newInput.model = "".concat(newInput.model, "_").concat(language.locale);
      newInput.locale = language.locale;
      console.log('__parseLanguageInput', input, newInput, language, newInput.model);
      return newInput;
    },
    onReset: function onReset() {},
    formSubmit: function formSubmit() {
      this.$emit('submit', this.form);
    },
    update: function update(object) {
      if (object.value !== undefined) this.form[object.name] = object.value;
      this.$emit('change', this.form);
    },
    filterForm: function filterForm(val) {// console.error('formupdatesValue', val)
      // let _this = this;
      // console.clear()
      // console.error('inputsVAl', val)
      // let _form = {}
      //
      //
      // val.forEach((item) => {
      //     let tempForm = {};
      //     _form[item.model] = _this.form[item.model];
      //     console.error('formData', item.model, _form)
      //     // tempForm[item.model] = _this.form[item.model]
      //     // return tempForm;
      // })
      // console.log('Object.keys(this.form)', this.form, _form)
    },
    onDelete: function onDelete() {
      this.$emit('delete', this.form);
    },
    checkCondition: function checkCondition(input) {
      return input.hide_condition && !this[input.hide_condition];
    },
    isHidden: function isHidden(input) {
      return input.hide;
    }
  }
});

/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&":
/*!**********************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css& ***!
  \**********************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\n.tab-form-container {\n    padding: 0 50px;\n}\n.basic-form-container {\n    padding-right: 160px;\n    padding-left: 50px;\n    padding-top: 20px;\n}\nspan.tab-locale-span {\n    min-width: 60% !important;\n}\n.theme--light.v-btn:not(.v-btn--flat):not(.v-btn--text):not(.v-btn--outlined) {\n    background-color: #1BC5BD !important;\n    color: white !important;\n}\n.form-group {\n    margin-bottom: 0;\n    padding-bottom: 0;\n}\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&":
/*!**************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css& ***!
  \**************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../../node_modules/css-loader??ref--7-1!../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../node_modules/postcss-loader/src??ref--7-2!../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Form.vue?vue&type=style&index=0&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14&":
/*!*******************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14& ***!
  \*******************************************************************************************************************************************************************************************************************************************************************/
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
  return _c(
    "div",
    [
      _c(
        "b-form",
        {
          on: {
            submit: function($event) {
              $event.preventDefault()
              return _vm.formSubmit($event)
            },
            reset: _vm.onReset
          }
        },
        [
          _vm._t("default"),
          _vm._v(" "),
          _vm.languagesInputs && _vm.languagesInputs.length > 0
            ? _c(
                "div",
                { staticClass: "tabs-content-form" },
                [
                  _c(
                    "v-tabs",
                    { attrs: { vertical: "" } },
                    [
                      _vm._l(_vm.languages, function(language, index) {
                        return _c(
                          "v-tab",
                          { key: "tab_" + language.locale },
                          [
                            _c("span", { staticClass: "tab-locale-span" }, [
                              _vm._v(" " + _vm._s(language.name))
                            ]),
                            _vm._v(" "),
                            _c("v-img", {
                              staticClass: "flag-icon",
                              attrs: { src: language.icon }
                            })
                          ],
                          1
                        )
                      }),
                      _vm._v(" "),
                      _vm._l(_vm.languages, function(language, i) {
                        return _c(
                          "v-tab-item",
                          { key: "tab_item_" + language.locale },
                          [
                            _c("keep-alive", [
                              _c(
                                "div",
                                { staticClass: "tab-form-container" },
                                _vm._l(_vm.languagesInputs, function(
                                  input,
                                  index
                                ) {
                                  return _c(
                                    "b-form-group",
                                    {
                                      directives: [
                                        {
                                          name: "show",
                                          rawName: "v-show",
                                          value: !_vm.isHidden(input),
                                          expression: "!isHidden(input)"
                                        }
                                      ],
                                      key: "form_group_" + index + "_" + i,
                                      attrs: {
                                        label: _vm.__trans(input.label),
                                        "label-for": "form_group_" + index,
                                        type: input.form_group_type,
                                        "label-cols": input.labelColumns
                                          ? input.labelColumns
                                          : 4,
                                        "label-cols-lg": "2"
                                      }
                                    },
                                    [
                                      _c(input.component + "-field", {
                                        key: "input_" + index + "_" + i,
                                        tag: "component",
                                        attrs: {
                                          properties: _vm.__parseLanguageInput(
                                            input,
                                            language
                                          ),
                                          oldValue: _vm.oldValue
                                        }
                                      })
                                    ],
                                    1
                                  )
                                }),
                                1
                              )
                            ])
                          ],
                          1
                        )
                      })
                    ],
                    2
                  )
                ],
                1
              )
            : _vm._e(),
          _vm._v(" "),
          _c(
            "div",
            { class: [_vm.inputsContainerClass, "row"] },
            [
              _vm._l(_vm.basicInputs, function(input, index) {
                return _c(
                  "b-form-group",
                  {
                    directives: [
                      {
                        name: "show",
                        rawName: "v-show",
                        value: !_vm.isHidden(input),
                        expression: "!isHidden(input)"
                      }
                    ],
                    key: "form_group_" + index,
                    class: input.class ? input.class : "col-md-12",
                    attrs: {
                      label: _vm.__trans(input.label),
                      "label-for": "form_group_" + index,
                      "label-cols": "4",
                      "label-cols-lg": "2"
                    }
                  },
                  [
                    _vm._t(
                      "input." + input.model,
                      [
                        _c(input.component + "-field", {
                          key: "input_" + index,
                          tag: "component",
                          attrs: { properties: input, oldValue: _vm.oldValue }
                        })
                      ],
                      {
                        properties: input,
                        index: index,
                        oldValue: _vm.oldValue
                      }
                    )
                  ],
                  2
                )
              }),
              _vm._v(" "),
              _vm._t("after_inputs", null, {
                valid: _vm.valid,
                oldValue: _vm.oldValue,
                isEdit: _vm.is_edit
              })
            ],
            2
          ),
          _vm._v(" "),
          !_vm.hideButtons
            ? _c(
                "v-btn",
                {
                  staticClass: "ma-2 white--text ",
                  attrs: {
                    loading: _vm.submit_loading,
                    disabled: _vm.submit_loading,
                    type: "submit",
                    color: "success"
                  }
                },
                [
                  _vm._v(
                    "\n            " +
                      _vm._s(_vm.__trans("submit")) +
                      "\n            "
                  ),
                  _c("v-icon", { attrs: { left: "", dark: "" } }, [
                    _vm._v(" flaticon-file-1")
                  ])
                ],
                1
              )
            : _vm._e()
        ],
        2
      )
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/form/Form.vue":
/*!***********************************************!*\
  !*** ./resources/js/components/form/Form.vue ***!
  \***********************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Form.vue?vue&type=template&id=061a5a14& */ "./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14&");
/* harmony import */ var _Form_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Form.vue?vue&type=script&lang=js& */ "./resources/js/components/form/Form.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./Form.vue?vue&type=style&index=0&lang=css& */ "./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ../../../../node_modules/vuetify-loader/lib/runtime/installComponents.js */ "./node_modules/vuetify-loader/lib/runtime/installComponents.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuetify/lib/components/VBtn */ "./node_modules/vuetify/lib/components/VBtn/index.js");
/* harmony import */ var vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! vuetify/lib/components/VIcon */ "./node_modules/vuetify/lib/components/VIcon/index.js");
/* harmony import */ var vuetify_lib_components_VImg__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! vuetify/lib/components/VImg */ "./node_modules/vuetify/lib/components/VImg/index.js");
/* harmony import */ var vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! vuetify/lib/components/VTabs */ "./node_modules/vuetify/lib/components/VTabs/index.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _Form_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* vuetify-loader */







_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4___default()(component, {VBtn: vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__["VBtn"],VIcon: vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_6__["VIcon"],VImg: vuetify_lib_components_VImg__WEBPACK_IMPORTED_MODULE_7__["VImg"],VTab: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_8__["VTab"],VTabItem: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_8__["VTabItem"],VTabs: vuetify_lib_components_VTabs__WEBPACK_IMPORTED_MODULE_8__["VTabs"]})


/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/form/Form.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/form/Form.vue?vue&type=script&lang=js&":
/*!************************************************************************!*\
  !*** ./resources/js/components/form/Form.vue?vue&type=script&lang=js& ***!
  \************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/babel-loader/lib??ref--4-0!../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Form.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&":
/*!********************************************************************************!*\
  !*** ./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css& ***!
  \********************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/style-loader!../../../../node_modules/css-loader??ref--7-1!../../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../../node_modules/postcss-loader/src??ref--7-2!../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Form.vue?vue&type=style&index=0&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=style&index=0&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14&":
/*!******************************************************************************!*\
  !*** ./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14& ***!
  \******************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../node_modules/vue-loader/lib??vue-loader-options!./Form.vue?vue&type=template&id=061a5a14& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/form/Form.vue?vue&type=template&id=061a5a14&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Form_vue_vue_type_template_id_061a5a14___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/core/config/languages.json":
/*!*************************************************!*\
  !*** ./resources/js/core/config/languages.json ***!
  \*************************************************/
/*! exports provided: 0, 1, 2, default */
/***/ (function(module) {

module.exports = JSON.parse("[{\"name\":\"العربية\",\"locale\":\"ar\",\"direction\":\"rtl\",\"is_default\":1,\"icon\":\"/media/flags/008-saudi-arabia.svg\"},{\"name\":\"English\",\"locale\":\"en\",\"direction\":\"ltr\",\"is_default\":0,\"icon\":\"/media/flags/020-flag.svg\"},{\"name\":\"Turkish\",\"locale\":\"tr\",\"direction\":\"ltr\",\"is_default\":0,\"icon\":\"/media/flags/006-turkey.svg\"}]");

/***/ })

}]);