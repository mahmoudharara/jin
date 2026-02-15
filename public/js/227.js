(window["webpackJsonp"] = window["webpackJsonp"] || []).push([[227],{

/***/ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js&":
/*!*********************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/babel-loader/lib??ref--4-0!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js& ***!
  \*********************************************************************************************************************************************************************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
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
  name: "CustomDataTable",
  props: {
    EndPoint: {
      required: true
    },
    resourceName: {
      required: false
    },
    overwriteRow: {
      required: false,
      "default": false
    },
    enableSearch: {
      required: false,
      "default": false
    },
    params: {
      required: false,
      "default": null
    },
    showSelect: {
      required: false,
      "default": true
    },
    staticColumns: {
      required: false,
      "default": null
    },
    hideDefaultHeader: {
      required: false,
      "default": false
    }
  },
  data: function data() {
    return {
      active: [],
      selected: [],
      resource: '',
      page: 1,
      paginator: null,
      extra: null,
      filterHash: '',
      rows: [],
      loading: true,
      options: {},
      actions_group: [],
      columns: [],
      filters: [],
      q: ''
    };
  },
  watch: {
    selected: {
      handler: function handler(newVal, old) {
        console.log('selected', newVal);
      },
      deep: true
    },
    loading: function loading() {// KTApp.block('#kt_blockui_content', {
      //     overlayColor: '#000000',
      //     state: 'primary',
      //     message: 'Processing...'
      // });
    }
  },
  mounted: function mounted() {
    this.fetch(1);

    var _this = this;

    _this.$root.$on('language-changed', function (language) {
      _this.fetch();
    });

    _this.$root.$on('reload-table', function (resource) {
      // if (resource === _this.resource)
      console.log('relode_table');

      _this.fetch();
    });

    _this.$root.$on('empty-selected-table', function (resource) {
      if (resource === _this.resource) _this.$set(_this, 'selected', []);
    });
  },
  methods: {
    search: function search() {
      _.debounce(this.fetch(), 2000);
    },
    deleteSelected: function deleteSelected() {
      var _this = this;

      _this.__swal({
        title: _this.__trans('sure_to_delete_selected_items'),
        icon: "warning",
        showCancelButton: true,
        confirmButtonClass: "danger",
        confirmButtonText: _this.__trans('delete'),
        cancelButtonText: _this.__trans('cancel')
      }).then(function (result) {
        if (result.value) {
          _this.request(_this.route("".concat(_this.resource, ".multi_delete")), {
            selected: _this.__selected
          }, function (_ref) {
            var data = _ref.data;

            _this.__successSwal(data.message);

            _this.selected = null;

            _this.fetch(_this.page);
          });
        }
      });
    },
    filterResource: function filterResource(hashedFilter) {
      this.filterHash = hashedFilter;
      this.fetch(null);
    },
    __goToSubCategories: function __goToSubCategories(item) {
      this.$router.push({
        name: 'sub-category.all',
        query: {
          category_id: item.id
        }
      });
    },
    handlePageChange: function handlePageChange(value) {
      this.page = value;
      this.fetch(value);
    },
    handleAction: function handleAction(action, row, resource) {
      this.$root.$emit("".concat(action.key, "-clicked"), row, action, resource);
    },
    handleActionGroup: function handleActionGroup(action) {
      this.$root.$emit("".concat(action.key, "-group-clicked"), this.__selected, action, this.resource);
    },
    fetch: function fetch(page) {
      var _this = this;

      _this.loading = true;
      var _hashedFilter = this.filterHash;
      _this.page = page || 1;
      this.request(this.EndPoint, {
        params: _objectSpread({
          page: page,
          per_page: _this.$route.query.per_page ? _this.$route.query.per_page : _this.perPage,
          filter: _hashedFilter,
          q: _this.q
        }, _this.params)
      }, function (_ref2) {
        var data = _ref2.data;
        _this.rows = data.data;
        _this.paginator = Object.assign({}, data.paginator);

        if (data.columns) {
          _this.columns = [];
          data.columns.forEach(function (column) {
            column.text = _this.$t(column.text);

            _this.columns.push(column);
          });
        }

        _this.filters = data.filters;
        _this.resource = data.resource;
        if (data.actions) _this.actions = data.actions;
        if (data.actions_group) _this.actions_group = data.actions_group;
        if (data.extra) _this.extra = data.extra;

        _this.$emit('data-fetched', data);
      }, function (xhr) {}, function (data) {
        _this.loading = false;
      });
    }
  },
  computed: {
    __columns: function __columns() {
      // return this.columns && this.columns.length > 0 ? this.columns : this.staticColumns
      return this.staticColumns && this.staticColumns.length > 0 ? this.staticColumns : this.columns;
    },
    customComponentColumns: function customComponentColumns() {
      return _.filter(this.columns, function (column) {
        return column.component;
      });
    },
    __selected: function __selected() {
      return _.map(this.selected, function (object) {
        if (object && object.id) return object.id;
      });
    },
    __resource: function __resource() {
      return this.resourceName ? this.resourceName : this.resource;
    },
    pagination: function pagination() {
      if (!this.paginator) return {
        page: 1,
        itemsPerPage: 10,
        pageStart: 1,
        pageStop: 10,
        pageCount: 0,
        itemsLength: 0
      };
      return {
        page: this.paginator.current_page,
        pageStart: this.paginator.from,
        pageStop: this.paginator.to,
        itemsPerPage: this.paginator.per_page,
        pageCount: this.rows.length,
        itemsLength: this.paginator.total
      };
    }
  }
});

/***/ }),

/***/ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&":
/*!****************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css& ***!
  \****************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {

exports = module.exports = __webpack_require__(/*! ../../../node_modules/css-loader/lib/css-base.js */ "./node_modules/css-loader/lib/css-base.js")(false);
// imports


// module
exports.push([module.i, "\nbutton.v-pagination__item.v-pagination__item--active.primary {\n    background-color: #F64E60 !important;\n    font-weight: 600;\n}\n.pagination-container {\n    padding: 15px;\n}\n.v-data-table__wrapper {\n    min-height: 430px;\n}\nimg.no-img-table {\n    width: 40%;\n    margin: 10%;\n}\nimg.no-img-table {\n    width: 40%;\n    margin: 5% 10% 5% 10%;\n}\np.no-result {\n    font-size: 20px;\n    font-weight: 500;\n    margin-bottom: 5%;\n}\n.v-progress-circular.v-progress-circular--indeterminate.red--text {\n    color: #f44336 !important;\n    caret-color: #f44336 !important;\n}\nbutton.v-icon.notranslate.warning {\n    background-color: #ff000000 !important;\n    color: orange;\n}\nbutton.v-icon.notranslate.primary {\n    background-color: #ff000000 !important;\n    color: #3F51B5;\n}\n\n\n", ""]);

// exports


/***/ }),

/***/ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&":
/*!********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/style-loader!./node_modules/css-loader??ref--7-1!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src??ref--7-2!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css& ***!
  \********************************************************************************************************************************************************************************************************************************************************************************************************************************************************************/
/*! no static exports found */
/***/ (function(module, exports, __webpack_require__) {


var content = __webpack_require__(/*! !../../../node_modules/css-loader??ref--7-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--7-2!../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../node_modules/vue-loader/lib??vue-loader-options!./CustomDataTable.vue?vue&type=style&index=0&lang=css& */ "./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&");

if(typeof content === 'string') content = [[module.i, content, '']];

var transform;
var insertInto;



var options = {"hmr":true}

options.transform = transform
options.insertInto = undefined;

var update = __webpack_require__(/*! ../../../node_modules/style-loader/lib/addStyles.js */ "./node_modules/style-loader/lib/addStyles.js")(content, options);

if(content.locals) module.exports = content.locals;

if(false) {}

/***/ }),

/***/ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690&":
/*!*************************************************************************************************************************************************************************************************************************************************************************!*\
  !*** ./node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!./node_modules/vuetify-loader/lib/loader.js??ref--12-0!./node_modules/vue-loader/lib??vue-loader-options!./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690& ***!
  \*************************************************************************************************************************************************************************************************************************************************************************/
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
    { staticClass: "custom-datatable" },
    [
      _vm.enableSearch
        ? _c(
            "v-card-title",
            [
              _vm._v(
                "\n        " + _vm._s(_vm.__trans("search")) + "\n        "
              ),
              _c("v-spacer"),
              _vm._v(" "),
              _c("v-text-field", {
                attrs: {
                  "append-icon": "flaticon-search",
                  label: _vm.__trans("search_text"),
                  "single-line": "",
                  "hide-details": ""
                },
                on: { input: _vm.search },
                model: {
                  value: _vm.q,
                  callback: function($$v) {
                    _vm.q = $$v
                  },
                  expression: "q"
                }
              })
            ],
            1
          )
        : _vm._e(),
      _vm._v(" "),
      _c("v-data-table", {
        staticClass: "elevation-1",
        attrs: {
          headers: _vm.__columns,
          items: _vm.rows,
          options: _vm.options,
          "server-items-length": _vm.pagination.total,
          loading: _vm.loading,
          "loading-text": "Loading... Please wait",
          "disable-pagination": "",
          "hide-default-footer": true,
          "hide-default-header": _vm.hideDefaultHeader,
          "single-select": false,
          "item-key": "id",
          "show-select": _vm.showSelect
        },
        on: {
          "update:options": function($event) {
            _vm.options = $event
          }
        },
        scopedSlots: _vm._u(
          [
            {
              key: "header",
              fn: function(props) {
                return [_vm._t("header", null, null, props)]
              }
            },
            {
              key: "top",
              fn: function() {
                return [
                  _c(
                    "div",
                    {
                      staticClass: "btn-toolbar justify-content-between",
                      attrs: {
                        role: "toolbar",
                        "aria-label": "Toolbar with button groups"
                      }
                    },
                    [
                      _c(
                        "div",
                        { staticClass: "col-md-9" },
                        [
                          _vm.filters && _vm.filters.length > 0
                            ? _c("c-filters", {
                                attrs: {
                                  filters: _vm.filters,
                                  "resource-name": _vm.resource
                                    ? _vm.resource
                                    : _vm.resourceName
                                },
                                on: { "filter-resource": _vm.filterResource }
                              })
                            : _vm._e()
                        ],
                        1
                      ),
                      _vm._v(" "),
                      _vm.selected && _vm.selected.length > 0
                        ? _c("div", { staticClass: "col-md-3 row mt-15" }, [
                            _c("h5", { staticClass: "m-2" }, [
                              _vm._v(
                                "\n                        تم تحديد " +
                                  _vm._s(_vm.selected.length) +
                                  " عنصر\n                    "
                              )
                            ]),
                            _vm._v(" "),
                            _c(
                              "div",
                              {
                                staticClass: "btn-group",
                                attrs: {
                                  role: "group",
                                  "aria-label": "First group"
                                }
                              },
                              _vm._l(_vm.actions_group, function(action, i) {
                                return _c(
                                  "v-btn",
                                  {
                                    key: "actions_group_" + i,
                                    attrs: {
                                      text: "",
                                      icon: "",
                                      color: action.color
                                    },
                                    on: {
                                      click: function($event) {
                                        return _vm.handleActionGroup(action)
                                      }
                                    }
                                  },
                                  [_c("v-icon", [_vm._v(_vm._s(action.icon))])],
                                  1
                                )
                              }),
                              1
                            )
                          ])
                        : _vm._e()
                    ]
                  )
                ]
              },
              proxy: true
            },
            {
              key: "no-data",
              fn: function() {
                return [
                  _c("div", { staticClass: "text-center" }, [
                    _c("img", {
                      staticClass: "no-img-table",
                      attrs: { src: "/media/no-data.svg", alt: "" }
                    }),
                    _vm._v(" "),
                    _c("p", { staticClass: "no-result" }, [
                      _vm._v(" " + _vm._s(_vm.$t("no_results")))
                    ])
                  ])
                ]
              },
              proxy: true
            },
            {
              key: "item.sub_categories",
              fn: function(ref) {
                var item = ref.item
                return [
                  _c(
                    "v-icon",
                    {
                      staticClass: "mr-2",
                      attrs: { small: "" },
                      on: {
                        click: function($event) {
                          return _vm.__goToSubCategories(item)
                        }
                      }
                    },
                    [_vm._v("\n                fa fa-eye\n            ")]
                  )
                ]
              }
            },
            {
              key: "item.actions",
              fn: function(ref) {
                var item = ref.item
                return _vm._l(_vm.actions, function(action, index) {
                  return _c(
                    "v-icon",
                    {
                      key: action.key,
                      class: ["mr-2", action.color],
                      attrs: { small: "" },
                      on: {
                        click: function($event) {
                          return _vm.handleAction(action, item, _vm.resource)
                        }
                      }
                    },
                    [
                      _vm._v(
                        "\n                " +
                          _vm._s(action.icon) +
                          "\n            "
                      )
                    ]
                  )
                })
              }
            },
            {
              key: "item.active",
              fn: function(ref) {
                var item = ref.item
                return [
                  _c("status-switch", {
                    attrs: {
                      endPoint: _vm.__resource + ".status",
                      item: item,
                      slug: "active"
                    }
                  })
                ]
              }
            },
            {
              key: "item.is_active",
              fn: function(ref) {
                var item = ref.item
                return [
                  _c("status-switch", {
                    attrs: {
                      endPoint: _vm.__resource + ".status",
                      item: item,
                      slug: "is_active"
                    }
                  })
                ]
              }
            },
            _vm._l(_vm.customComponentColumns, function(column) {
              return {
                key: "item." + column.value,
                fn: function(ref) {
                  var item = ref.item
                  return [
                    _c(column.component, {
                      tag: "component",
                      attrs: { item: item, column: column, slug: column.value }
                    })
                  ]
                }
              }
            }),
            _vm.overwriteRow
              ? {
                  key: "item",
                  fn: function(props) {
                    return [_vm._t("item", null, null, props)]
                  }
                }
              : null,
            {
              key: "footer",
              fn: function() {
                return [
                  _vm.rows && _vm.rows.length > 0
                    ? _c(
                        "div",
                        { staticClass: "pagination-container" },
                        [
                          _c("v-pagination", {
                            attrs: {
                              length: _vm.paginator
                                ? _vm.paginator.last_page
                                : 0,
                              circle: ""
                            },
                            on: { input: _vm.handlePageChange },
                            model: {
                              value: _vm.page,
                              callback: function($$v) {
                                _vm.page = $$v
                              },
                              expression: "page"
                            }
                          })
                        ],
                        1
                      )
                    : _vm._e()
                ]
              },
              proxy: true
            }
          ],
          null,
          true
        ),
        model: {
          value: _vm.selected,
          callback: function($$v) {
            _vm.selected = $$v
          },
          expression: "selected"
        }
      })
    ],
    1
  )
}
var staticRenderFns = []
render._withStripped = true



/***/ }),

/***/ "./resources/js/components/CustomDataTable.vue":
/*!*****************************************************!*\
  !*** ./resources/js/components/CustomDataTable.vue ***!
  \*****************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! ./CustomDataTable.vue?vue&type=template&id=1f093690& */ "./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690&");
/* harmony import */ var _CustomDataTable_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__ = __webpack_require__(/*! ./CustomDataTable.vue?vue&type=script&lang=js& */ "./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport *//* harmony import */ var _CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_2__ = __webpack_require__(/*! ./CustomDataTable.vue?vue&type=style&index=0&lang=css& */ "./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&");
/* harmony import */ var _node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__ = __webpack_require__(/*! ../../../node_modules/vue-loader/lib/runtime/componentNormalizer.js */ "./node_modules/vue-loader/lib/runtime/componentNormalizer.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4__ = __webpack_require__(/*! ../../../node_modules/vuetify-loader/lib/runtime/installComponents.js */ "./node_modules/vuetify-loader/lib/runtime/installComponents.js");
/* harmony import */ var _node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4___default = /*#__PURE__*/__webpack_require__.n(_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4__);
/* harmony import */ var vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__ = __webpack_require__(/*! vuetify/lib/components/VBtn */ "./node_modules/vuetify/lib/components/VBtn/index.js");
/* harmony import */ var vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__ = __webpack_require__(/*! vuetify/lib/components/VCard */ "./node_modules/vuetify/lib/components/VCard/index.js");
/* harmony import */ var vuetify_lib_components_VDataTable__WEBPACK_IMPORTED_MODULE_7__ = __webpack_require__(/*! vuetify/lib/components/VDataTable */ "./node_modules/vuetify/lib/components/VDataTable/index.js");
/* harmony import */ var vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_8__ = __webpack_require__(/*! vuetify/lib/components/VIcon */ "./node_modules/vuetify/lib/components/VIcon/index.js");
/* harmony import */ var vuetify_lib_components_VPagination__WEBPACK_IMPORTED_MODULE_9__ = __webpack_require__(/*! vuetify/lib/components/VPagination */ "./node_modules/vuetify/lib/components/VPagination/index.js");
/* harmony import */ var vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_10__ = __webpack_require__(/*! vuetify/lib/components/VGrid */ "./node_modules/vuetify/lib/components/VGrid/index.js");
/* harmony import */ var vuetify_lib_components_VTextField__WEBPACK_IMPORTED_MODULE_11__ = __webpack_require__(/*! vuetify/lib/components/VTextField */ "./node_modules/vuetify/lib/components/VTextField/index.js");






/* normalize component */

var component = Object(_node_modules_vue_loader_lib_runtime_componentNormalizer_js__WEBPACK_IMPORTED_MODULE_3__["default"])(
  _CustomDataTable_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_1__["default"],
  _CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__["render"],
  _CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"],
  false,
  null,
  null,
  null
  
)

/* vuetify-loader */








_node_modules_vuetify_loader_lib_runtime_installComponents_js__WEBPACK_IMPORTED_MODULE_4___default()(component, {VBtn: vuetify_lib_components_VBtn__WEBPACK_IMPORTED_MODULE_5__["VBtn"],VCardTitle: vuetify_lib_components_VCard__WEBPACK_IMPORTED_MODULE_6__["VCardTitle"],VDataTable: vuetify_lib_components_VDataTable__WEBPACK_IMPORTED_MODULE_7__["VDataTable"],VIcon: vuetify_lib_components_VIcon__WEBPACK_IMPORTED_MODULE_8__["VIcon"],VPagination: vuetify_lib_components_VPagination__WEBPACK_IMPORTED_MODULE_9__["VPagination"],VSpacer: vuetify_lib_components_VGrid__WEBPACK_IMPORTED_MODULE_10__["VSpacer"],VTextField: vuetify_lib_components_VTextField__WEBPACK_IMPORTED_MODULE_11__["VTextField"]})


/* hot reload */
if (false) { var api; }
component.options.__file = "resources/js/components/CustomDataTable.vue"
/* harmony default export */ __webpack_exports__["default"] = (component.exports);

/***/ }),

/***/ "./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js&":
/*!******************************************************************************!*\
  !*** ./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js& ***!
  \******************************************************************************/
/*! exports provided: default */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/babel-loader/lib??ref--4-0!../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../node_modules/vue-loader/lib??vue-loader-options!./CustomDataTable.vue?vue&type=script&lang=js& */ "./node_modules/babel-loader/lib/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=script&lang=js&");
/* empty/unused harmony star reexport */ /* harmony default export */ __webpack_exports__["default"] = (_node_modules_babel_loader_lib_index_js_ref_4_0_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_script_lang_js___WEBPACK_IMPORTED_MODULE_0__["default"]); 

/***/ }),

/***/ "./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&":
/*!**************************************************************************************!*\
  !*** ./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css& ***!
  \**************************************************************************************/
/*! no static exports found */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/style-loader!../../../node_modules/css-loader??ref--7-1!../../../node_modules/vue-loader/lib/loaders/stylePostLoader.js!../../../node_modules/postcss-loader/src??ref--7-2!../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../node_modules/vue-loader/lib??vue-loader-options!./CustomDataTable.vue?vue&type=style&index=0&lang=css& */ "./node_modules/style-loader/index.js!./node_modules/css-loader/index.js?!./node_modules/vue-loader/lib/loaders/stylePostLoader.js!./node_modules/postcss-loader/src/index.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=style&index=0&lang=css&");
/* harmony import */ var _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0___default = /*#__PURE__*/__webpack_require__.n(_node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__);
/* harmony reexport (unknown) */ for(var __WEBPACK_IMPORT_KEY__ in _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__) if(["default"].indexOf(__WEBPACK_IMPORT_KEY__) < 0) (function(key) { __webpack_require__.d(__webpack_exports__, key, function() { return _node_modules_style_loader_index_js_node_modules_css_loader_index_js_ref_7_1_node_modules_vue_loader_lib_loaders_stylePostLoader_js_node_modules_postcss_loader_src_index_js_ref_7_2_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_style_index_0_lang_css___WEBPACK_IMPORTED_MODULE_0__[key]; }) }(__WEBPACK_IMPORT_KEY__));


/***/ }),

/***/ "./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690&":
/*!************************************************************************************!*\
  !*** ./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690& ***!
  \************************************************************************************/
/*! exports provided: render, staticRenderFns */
/***/ (function(module, __webpack_exports__, __webpack_require__) {

"use strict";
__webpack_require__.r(__webpack_exports__);
/* harmony import */ var _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__ = __webpack_require__(/*! -!../../../node_modules/vue-loader/lib/loaders/templateLoader.js??vue-loader-options!../../../node_modules/vuetify-loader/lib/loader.js??ref--12-0!../../../node_modules/vue-loader/lib??vue-loader-options!./CustomDataTable.vue?vue&type=template&id=1f093690& */ "./node_modules/vue-loader/lib/loaders/templateLoader.js?!./node_modules/vuetify-loader/lib/loader.js?!./node_modules/vue-loader/lib/index.js?!./resources/js/components/CustomDataTable.vue?vue&type=template&id=1f093690&");
/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "render", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__["render"]; });

/* harmony reexport (safe) */ __webpack_require__.d(__webpack_exports__, "staticRenderFns", function() { return _node_modules_vue_loader_lib_loaders_templateLoader_js_vue_loader_options_node_modules_vuetify_loader_lib_loader_js_ref_12_0_node_modules_vue_loader_lib_index_js_vue_loader_options_CustomDataTable_vue_vue_type_template_id_1f093690___WEBPACK_IMPORTED_MODULE_0__["staticRenderFns"]; });



/***/ })

}]);