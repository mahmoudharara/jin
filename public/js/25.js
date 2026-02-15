(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[25],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js&":
/*!*****************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js& ***!
  \*****************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _core_services_store_breadcrumbs_module__WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! @/core/services/store/breadcrumbs.module */ "./resources/js/core/services/store/breadcrumbs.module.js");
/* harmony import */ var _partials_inputs__WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./partials/inputs */ "./resources/js/view/pages/item/partials/inputs.js");
/* harmony import */ var _mixins__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../mixins */ "./resources/js/mixins/index.js");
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
  mixins: [_mixins__WEBPACK_IMPORTED_MODULE_2__["formBuilder"]],
  data: function data() {
    return {
      inputs: _partials_inputs__WEBPACK_IMPORTED_MODULE_1__["default"],
      redirect_to: {
        name: 'item.all'
      },
      resource: 'item',
      title_key: 'locale_name'
    };
  },
  methods: {
    onCreated: function onCreated() {
      var _this = this;

      var hint_note = this.findInput(this.inputs, 'hint_note');
      this.$set(hint_note, 'hide', true);

      _this.listenFormChanges(function (model, value) {
        if (model !== 'has_note') return;
        var object = this.findInput(this.inputs, 'hint_note');
        this.$set(object, 'hide', parseInt(value) !== 1);
      }.bind(this));

      this.$store.dispatch(_core_services_store_breadcrumbs_module__WEBPACK_IMPORTED_MODULE_0__["SET_BREADCRUMB"], [{
        title: "Vuetify",
        route: "alerts"
      }, {
        title: "Form Inputs & Control",
        route: "autocompletes"
      }, {
        title: "Fileinptus"
      }]);
    }
  }
});

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e&":
/*!*********************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e& ***!
  \*********************************************************************************************************************************************************************************************************************************************************************/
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
  return _c("div", [
    _c("div", { staticClass: "row" }, [
      _c(
        "div",
        { staticClass: "col-md-12" },
        [
          _c("KTCodePreview", {
            attrs: { lang: true, title: _vm.pageTitle },
            scopedSlots: _vm._u([
              {
                key: "preview",
                fn: function() {
                  return [
                    _c("ValidationObserver", {
                      ref: "observer",
                      attrs: { slim: "" },
                      scopedSlots: _vm._u([
                        {
                          key: "default",
                          fn: function(ref) {
                            var valid = ref.valid
                            var validate = ref.validate
                            return [
                              _c(
                                "c-form",
                                {
                                  attrs: {
                                    submit_loading: _vm.is_form_loading,
                                    valid: valid,
                                    inputs: _vm.inputs,
                                    oldValue: _vm.oldValue
                                  },
                                  on: {
                                    change: _vm.updateForm,
                                    submit: function($event) {
                                      validate().then(_vm.formSubmit)
                                    }
                                  }
                                },
                                [
                                  _c("validation-watcher", {
                                    attrs: { valid: valid },
                                    on: {
                                      validationObserver:
                                        _vm.validationObserver,
                                      onValidChanged: _vm.onValidChanged
                                    }
                                  })
                                ],
                                1
                              )
                            ]
                          }
                        }
                      ])
                    })
                  ]
                },
                proxy: true
              }
            ])
          })
        ],
        1
      )
    ])
  ])
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/view/pages/item/Create.vue":
/*!*************************************************!*\
  !*** ./resources/js/view/pages/item/Create.vue ***!
  \*************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./Create.vue?vue&type=template&id=82c8993e& */ "./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e&");
/* harmony import */ var _Create_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./Create.vue?vue&type=script&lang=js& */ "./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ../../../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");





/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_2__["default"])(
  _Create_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__["render"],
  _Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/view/pages/item/Create.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js&":
/*!**************************************************************************!*\
  !*** ./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js& ***!
  \**************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Create_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/babel-loader/lib??ref--4-0!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Create.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/item/Create.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Create_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e&":
/*!********************************************************************************!*\
  !*** ./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e& ***!
  \********************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../../../node_modules/vue-loader/lib??vue-loader-options!./Create.vue?vue&type=template&id=82c8993e& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/view/pages/item/Create.vue?vue&type=template&id=82c8993e&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_Create_vue_vue_type_template_id_82c8993e___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ }),

/***/ "./resources/js/view/pages/item/partials/inputs.js":
/*!*********************************************************!*\
  !*** ./resources/js/view/pages/item/partials/inputs.js ***!
  \*********************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony default export */ __webpack_exports__["default"] = ([{
  component: 'input',
  model: 'name',
  label: 'item.name',
  rules: {
    required: false
  },
  multiLang: true
}, {
  component: 'input',
  model: 'unit',
  label: 'unit',
  rules: {
    required: false
  },
  multiLang: true
}, {
  component: 'text-area',
  model: 'description',
  label: 'description',
  rules: {
    required: false
  },
  multiLang: true
}, {
  component: 'tags',
  model: 'keyword',
  label: 'keywords',
  rules: {
    required: false
  },
  multiLang: false
}, {
  component: 'input',
  model: 'barcode',
  label: 'barcode',
  rules: {
    required: false
  }
}, {
  component: 'input',
  model: 'price',
  label: 'price',
  inputType: 'text',
  rules: {
    required: true
  }
}, {
  component: 'input',
  model: 'discount_price',
  label: 'discount_price',
  inputType: 'text',
  rules: {
    required: false
  }
}, {
  component: 'input',
  model: 'limit_store_buy',
  label: 'limit_store_buy',
  inputType: 'number',
  rules: {
    required: false
  }
}, {
  component: 'input',
  model: 'highest_quantity',
  label: 'highest_quantity',
  inputType: 'number',
  rules: {
    required: true
  }
}, {
  component: 'category',
  model: 'categories',
  label: 'place_of_presentation',
  rules: {
    required: true
  }
}, {
  component: 'place',
  model: 'prices',
  label: 'location_prices',
  rules: {
    required: false
  }
}, // {
//     component: 'custom-select',
//     selectProps: {
//         model: 'category_id',
//         label: 'category.name',
//         option_name: 'locale_name',
//         "search-nested": true,
//         "flatten-search-results": true,
//         "value-consists-of": "BRANCH_PRIORITY",
//         normalizer: function (node) {
//             return {
//                 id: node.id,
//                 label: node.locale_name,
//                 children: null
//             }
//         },
//         vuex: {
//             module: 'setting',
//             getter: 'getCategories',
//             filter: function (options) {
//                 return options;
//             },
//         },
//         rules: {
//             required: true,
//         }
//     },
//     inputs: [
//         {
//             component: 'select',
//             model: 'sub_category_id',
//             options: [
//                 {
//                     name: 'ff',
//                     id: 1,
//                 },
//                 {
//                     name: '222ff',
//                     id: 2,
//                 },
//             ],
//             option_name: 'name',
//             option_value: 'id',
//         }
//     ],
//     model: 'categories',
//     label: 'category.name',
//     rules: {
//         required: true,
//     },
// },
{
  component: 'tree',
  model: 'feature_id',
  label: 'feature.name',
  option_name: 'name_ar',
  option_value: 'id',
  "search-nested": true,
  multiple: false,
  endPoint: {
    route: 'feature.index',
    params: {
      no_pagination: true
    }
  },
  rules: {
    required: true
  }
}, {
  component: 'tree',
  model: 'brands_id',
  label: 'brand.name',
  option_name: 'name_ar',
  option_value: 'id',
  "search-nested": true,
  multiple: false,
  endPoint: {
    route: 'brand.index',
    params: {
      no_pagination: true
    }
  },
  rules: {
    required: true
  }
}, {
  component: "switch",
  model: "has_note",
  label: "has_note"
}, {
  component: "input",
  model: "hint_note",
  label: "hint_note"
}, // {
//     component: 'tree',
//     model: 'category_id',
//     label: 'category.name',
//     option_name: 'locale_name',
//     option_value: 'id',
//     hide_children: true,
//     "search-nested": true,
//     "flatten-search-results": true,
//     "value-consists-of": "BRANCH_PRIORITY",
//     // "disable-branch-nodes": true,
//     multiple: false,
//     // options: [
//     //     {
//     //         id: 1,
//     //         locale_name: 'ffff'
//     //     }
//     // ],
//     // vuex: {
//     //     module: 'setting',
//     //     getter: 'getCategories',
//     //     filter: function (options) {
//     //         return options;
//     //     },
//     // },
//     endPoint: {route: 'category.index', params: {no_pagination: true}},
//     rules: {
//         required: true,
//     },
// },
{
  component: 'image',
  model: 'image',
  label: 'item.image',
  image_url_option: 'image_url',
  rules: {
    required: true
  },
  styleAttribute: 'width:250px !important ;height : 250px !important'
}, {
  component: "switch",
  model: "active",
  label: "status",
  value: true
}]);

/***/ })

}]);