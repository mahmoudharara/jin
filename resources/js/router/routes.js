const routes = [
    {
        path: "/",
        redirect: "/dashboard",
        component: () => import("@/view/layout/Layout"),
        children: [
            {
                path: "/dashboard",
                name: "dashboard",
                component: () => import("@/view/pages/Dashboard.vue")
            },
            {
                path: "/category",
                name: "category",
                component: () => import("@/view/pages/category/Index.vue"),
                children: [
                    {
                        path: "/category",
                        name: "category.all",
                        component: () => import("@/view/pages/category/List.vue"),
                    },
                    {
                        path: "create",
                        name: "category.create",
                        component: () => import("@/view/pages/category/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "category.edit",
                        component: () => import("@/view/pages/category/Create.vue")
                    },

                    {
                        path: "sub_category_upload",
                        name: "category.sub_category_upload",
                        component: () => import("@/view/pages/category/subCategoryUpload.vue")
                    },
                ]
            },
            {
                path: "/offer-slider",
                name: "offer-slider",
                component: () => import("@/view/pages/offerSlider/Index.vue"),
                children: [
                    {
                        path: "/offer-slider",
                        name: "offer-slider.all",
                        component: () => import("@/view/pages/offerSlider/List.vue"),
                    },
                    {
                        path: "create",
                        name: "offer-slider.create",
                        component: () => import("@/view/pages/offerSlider/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "offer-slider.edit",
                        component: () => import("@/view/pages/offerSlider/Create.vue")
                    },
                ]
            },
            {
                path: "/slider",
                name: "slider",
                component: () => import("@/view/pages/slider/Index.vue"),
                children: [
                    {
                        path: "/slider",
                        name: "slider.all",
                        component: () => import("@/view/pages/slider/List.vue"),
                    },
                    {
                        path: "create",
                        name: "slider.create",
                        component: () => import("@/view/pages/slider/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "slider.edit",
                        component: () => import("@/view/pages/slider/Create.vue")
                    },
                ]
            },
            {
                path: "/place",
                name: "place",
                component: () => import("@/view/pages/place/Index.vue"),
                children: [
                    {
                        path: "/place",
                        name: "place.all",
                        component: () => import("@/view/pages/place/List.vue"),
                    },
                    {
                        path: "create",
                        name: "place.create",
                        component: () => import("@/view/pages/place/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "place.edit",
                        component: () => import("@/view/pages/place/Create.vue")
                    },
                ]
            },
            {
                path: "/report",
                name: "report",
                component: () => import("@/view/pages/report/Index.vue"),
                children: [
                    {
                        path: "/report",
                        name: "report.show",
                        component: () => import("@/view/pages/report/Show.vue"),
                    },
                ]
            },
            {
                path: "/item",
                name: "item",
                component: () => import("@/view/pages/item/Index.vue"),
                children: [
                    {
                        path: "/item",
                        name: "item.all",
                        component: () => import("@/view/pages/item/List.vue"),
                    },
                    {
                        path: "create",
                        name: "item.create",
                        component: () => import("@/view/pages/item/Create.vue")
                    },
                    {
                        path: "excel_create_item",
                        name: "item.excel_create",
                        component: () => import("@/view/pages/item/ExcelCreateItem.vue")
                    },
                    {
                        path: "import",
                        name: "item.import",
                        component: () => import("@/view/pages/item/ItemImport.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "item.edit",
                        component: () => import("@/view/pages/item/Create.vue")
                    },
                    {
                        path: ":id/show",
                        name: "item.show",
                        component: () => import("@/view/pages/item/Show.vue")
                    },
                ]
            },
            {
                path: "/customer",
                name: "customer",
                component: () => import("@/view/pages/customer/Index.vue"),
                children: [
                    {
                        path: "/customer",
                        name: "customer.all",
                        component: () => import("@/view/pages/customer/List.vue"),
                    },
                    {
                        path: ":id/edit",
                        name: "customer.edit",
                        component: () => import("@/view/pages/customer/Create.vue")
                    },
                    {
                        path: ":id/show",
                        name: "customer.show",
                        component: () => import("@/view/pages/customer/Show.vue")
                    },
                ]
            },
            {
                path: "sub-category",
                name: "sub-category",
                component: () => import("@/view/pages/sub-category/Index.vue"),
                children: [
                    {
                        path: ":category_id",
                        name: "sub-category.all",
                        component: () => import("@/view/pages/sub-category/List.vue"),
                    },
                    {
                        path: ":category_id/create",
                        name: "sub-category.create",
                        component: () => import("@/view/pages/sub-category/Create.vue")
                    },
                    {
                        path: ":category_id/:id/edit",
                        name: "sub-category.edit",
                        component: () => import("@/view/pages/sub-category/Create.vue")
                    },
                ]
            },
            {
                path: "country",
                name: "country",
                component: () => import("@/view/pages/country/Index.vue"),
                children: [
                    {
                        path: "country",
                        name: "country.all",
                        component: () => import("@/view/pages/country/List.vue"),
                    },
                    {
                        path: "create",
                        name: "country.create",
                        component: () => import("@/view/pages/country/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "country.edit",
                        component: () => import("@/view/pages/country/Create.vue")
                    },
                ]
            },

            {
                path: "brand",
                name: "brand",
                component: () => import("@/view/pages/brand/Index.vue"),
                children: [
                    {
                        path: "brand",
                        name: "brand.all",
                        component: () => import("@/view/pages/brand/List.vue"),
                    },
                    {
                        path: "create",
                        name: "brand.create",
                        component: () => import("@/view/pages/brand/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "brand.edit",
                        component: () => import("@/view/pages/brand/Create.vue")
                    },
                ]
            },
            {
                path: "piece",
                name: "piece",
                component: () => import("@/view/pages/piece/Index.vue"),
                children: [
                    {
                        path: "piece",
                        name: "piece.all",
                        component: () => import("@/view/pages/piece/List.vue"),
                    },
                    {
                        path: "create",
                        name: "piece.create",
                        component: () => import("@/view/pages/piece/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "piece.edit",
                        component: () => import("@/view/pages/piece/Create.vue")
                    },
                ]
            },
            {
                path: "products-group",
                name: "products_group",
                component: () => import("@/view/pages/productsGroup/Index.vue"),
                children: [
                    {
                        path: "products-group",
                        name: "products_group.all",
                        component: () => import("@/view/pages/productsGroup/List.vue"),
                    },
                    {
                        path: "create",
                        name: "products_group.create",
                        component: () => import("@/view/pages/productsGroup/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "products_group.edit",
                        component: () => import("@/view/pages/productsGroup/Create.vue")
                    },
                ]
            },
            {
                path: "order",
                name: "order",
                component: () => import("@/view/pages/order/Index.vue"),
                children: [
                    {
                        path: "previous",
                        name: "order.previous",
                        component: () => import("@/view/pages/order/Previous.vue"),
                    },
                    {
                        path: "today",
                        name: "order.today",
                        component: () => import("@/view/pages/order/Today.vue"),
                    },
                    {
                        path: "tomorrow",
                        name: "order.tomorrow",
                        component: () => import("@/view/pages/order/Tomorrow.vue"),
                    },
                ]
            },
            {
                path: "feature",
                name: "feature",
                component: () => import("@/view/pages/feature/Index.vue"),
                children: [
                    {
                        path: "feature",
                        name: "feature.all",
                        component: () => import("@/view/pages/feature/List.vue"),
                    },
                    {
                        path: "create",
                        name: "feature.create",
                        component: () => import("@/view/pages/feature/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "feature.edit",
                        component: () => import("@/view/pages/feature/Create.vue")
                    },
                ]
            },
            {
                path: "delivery",
                name: "delivery",
                component: () => import("@/view/pages/delivery/Index.vue"),
                children: [
                    {
                        path: "delivery",
                        name: "delivery.all",
                        component: () => import("@/view/pages/delivery/List.vue"),

                    },
                    {
                        path: "create",
                        name: "delivery.create",
                        component: () => import("@/view/pages/delivery/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "delivery.edit",
                        component: () => import("@/view/pages/delivery/Create.vue")
                    },
                ]
            },
            {
                path: "promo",
                name: "promo",
                component: () => import("@/view/pages/promo/Index.vue"),
                children: [
                    {
                        path: "promo",
                        name: "promo.all",
                        component: () => import("@/view/pages/promo/List.vue"),

                    },
                    {
                        path: "create",
                        name: "promo.create",
                        component: () => import("@/view/pages/promo/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "promo.edit",
                        component: () => import("@/view/pages/promo/Create.vue")
                    },
                ]
            },
            {
                path: "admin",
                name: "admin",
                component: () => import("@/view/pages/admin/Index.vue"),
                children: [
                    {
                        path: "country",
                        name: "admin.country",
                        component: () => import("@/view/pages/admin/CountryUser.vue"),

                    },
                    {
                        path: "user",
                        name: "admin.user",
                        component: () => import("@/view/pages/admin/User.vue"),

                    },
                    {
                        path: "create",
                        name: "admin.create",
                        component: () => import("@/view/pages/admin/Create.vue")
                    },
                    {
                        path: "create-user",
                        name: "admin.createUser",
                        component: () => import("@/view/pages/admin/CreateUser.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "admin.edit",
                        component: () => import("@/view/pages/admin/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "admin.user.edit",
                        component: () => import("@/view/pages/admin/CreateUser.vue")
                    },
                ]
            },
            {
                path: "app",
                name: "app",
                component: () => import("@/view/pages/app/Index.vue"),
                children: [
                    {
                        path: "app",
                        name: "app.all",
                        component: () => import("@/view/pages/app/List.vue"),

                    },
                    {
                        path: "create",
                        name: "app.create",
                        component: () => import("@/view/pages/app/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "app.edit",
                        component: () => import("@/view/pages/app/Create.vue")
                    },
                ]
            },
            {
                path: "role",
                name: "role",
                component: () => import("@/view/pages/role/Index.vue"),
                children: [
                    {
                        path: "",
                        name: "role.all",
                        component: () => import("@/view/pages/role/List.vue"),

                    },
                    {
                        path: "create",
                        name: "role.create",
                        component: () => import("@/view/pages/role/Create.vue")
                    },
                    {
                        path: ":id/edit",
                        name: "role.edit",
                        component: () => import("@/view/pages/role/Create.vue")
                    },
                ]
            },
            {
                path: "store",
                name: "store",
                component: () => import("@/view/pages/store/Index.vue"),
                children: [
                    {
                        path: "store",
                        name: "store.all",
                        component: () => import("@/view/pages/store/List.vue"),

                    },

                    {
                        path: "items",
                        name: "store.items",
                        component: () => import("@/view/pages/store/ListItems.vue"),

                    },
                    {
                        path: "uplod-random-amount",
                        name: "store.uplodRandomAmount",
                        component: () => import("@/view/pages/store/UplodRandomAmount.vue"),

                    },
                    {
                        path: "upload-item-price",
                        name: "store.uploadItemPrice",
                        component: () => import("@/view/pages/store/UploadItemPrice.vue"),

                    },
                    {
                        path: "sulala-items-create",
                        name: "store.sulala_items_create",
                        component: () => import("@/view/pages/store/UploadSulalaItems.vue"),

                    },
                ]
            },

            {
                path: "store-item-transaction",
                name: "store-item-transaction",
                component: () => import("@/view/pages/store/Index.vue"),
                children: [
                    {
                        path: ":item_id/:location_id/transaction",
                        name: "store.transaction",
                        component: () => import("@/view/pages/store/ListItemTransaction.vue"),

                    },]
            },
            {
                path: "/notification",
                name: "notification",
                component: () => import("@/view/pages/notification/Index.vue"),
                children: [
                    {
                        path: "/notification",
                        name: "notification.all",
                        component: () => import("@/view/pages/notification/List.vue"),
                    },
                    {
                        path: "send",
                        name: "notification.send",
                        component: () => import("@/view/pages/notification/Send.vue")
                    },
                ]
            },
            {
                path: "/policy",
                name: "policy",
                component: () => import("@/view/pages/Policy.vue"),
            },
            {
                path: "/social",
                name: "social",
                component: () => import("@/view/pages/Social.vue"),
            },
            {
                path: "/builder",
                name: "builder",
                component: () => import("@/view/pages/Builder.vue"),
            },
            {
                path: "/sort",
                name: "sort",
                component: () => import("@/view/pages/sort/Sort.vue"),
            },  {
                path: "/chat",
                name: "chat",
                component: () => import("@/view/pages/chat/App.vue"),
            },
            {
                path: "/vue-bootstrap",
                name: "vue-bootstrap",
                component: () =>
                    import("@/view/pages/vue-bootstrap/VueBootstrap.vue"),
                children: [
                    {
                        path: "alert",
                        name: "vue-bootstrap-alert",
                        component: () => import("@/view/pages/vue-bootstrap/Alert.vue")
                    },
                    {
                        path: "badge",
                        name: "vue-bootstrap-badge",
                        component: () => import("@/view/pages/vue-bootstrap/Badge.vue")
                    },
                    {
                        path: "button",
                        name: "vue-bootstrap-button",
                        component: () => import("@/view/pages/vue-bootstrap/Button.vue")
                    },
                    {
                        path: "button-group",
                        name: "vue-bootstrap-button-group",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/ButtonGroup.vue")
                    },
                    {
                        path: "button-toolbar",
                        name: "vue-bootstrap-button-toolbar",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/ButtonToolbar.vue")
                    },
                    {
                        path: "card",
                        name: "vue-bootstrap-card",
                        component: () => import("@/view/pages/vue-bootstrap/Card.vue")
                    },
                    {
                        path: "carousel",
                        name: "vue-bootstrap-carousel",
                        component: () => import("@/view/pages/vue-bootstrap/Carousel.vue")
                    },
                    {
                        path: "collapse",
                        name: "vue-bootstrap-collapse",
                        component: () => import("@/view/pages/vue-bootstrap/Collapse.vue")
                    },
                    {
                        path: "dropdown",
                        name: "vue-bootstrap-dropdown",
                        component: () => import("@/view/pages/vue-bootstrap/Dropdown.vue")
                    },
                    {
                        path: "embed",
                        name: "vue-bootstrap-embed",
                        component: () => import("@/view/pages/vue-bootstrap/Embed.vue")
                    },
                    {
                        path: "form",
                        name: "vue-bootstrap-form",
                        component: () => import("@/view/pages/vue-bootstrap/Form.vue")
                    },
                    {
                        path: "form-checkbox",
                        name: "vue-bootstrap-form-checkbox",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormCheckbox.vue")
                    },
                    {
                        path: "form-file",
                        name: "vue-bootstrap-form-file",
                        component: () => import("@/view/pages/vue-bootstrap/FormFile.vue")
                    },
                    {
                        path: "form-group",
                        name: "vue-bootstrap-form-group",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormGroup.vue")
                    },
                    {
                        path: "form-input",
                        name: "vue-bootstrap-form-input",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormInput.vue")
                    },
                    {
                        path: "form-radio",
                        name: "vue-bootstrap-form-radio",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormRadio.vue")
                    },
                    {
                        path: "form-select",
                        name: "vue-bootstrap-form-select",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormSelect.vue")
                    },
                    {
                        path: "form-textarea",
                        name: "vue-bootstrap-form-textarea",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/FormTextarea.vue")
                    },
                    {
                        path: "image",
                        name: "vue-bootstrap-image",
                        component: () => import("@/view/pages/vue-bootstrap/Image.vue")
                    },
                    {
                        path: "input-group",
                        name: "vue-bootstrap-input-group",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/InputGroup.vue")
                    },
                    {
                        path: "jumbotron",
                        name: "vue-bootstrap-jumbotron",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/Jumbotron.vue")
                    },
                    {
                        path: "layout-grid-system",
                        name: "vue-bootstrap-layout-grid-system",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/LayoutGridSystem.vue")
                    },
                    {
                        path: "link",
                        name: "vue-bootstrap-link",
                        component: () => import("@/view/pages/vue-bootstrap/Link.vue")
                    },
                    {
                        path: "list-group",
                        name: "vue-bootstrap-list-group",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/ListGroup.vue")
                    },
                    {
                        path: "media",
                        name: "vue-bootstrap-media",
                        component: () => import("@/view/pages/vue-bootstrap/Media.vue")
                    },
                    {
                        path: "modal",
                        name: "vue-bootstrap-modal",
                        component: () => import("@/view/pages/vue-bootstrap/Modal.vue")
                    },
                    {
                        path: "nav",
                        name: "vue-bootstrap-nav",
                        component: () => import("@/view/pages/vue-bootstrap/Nav.vue")
                    },
                    {
                        path: "navbar",
                        name: "vue-bootstrap-navbar",
                        component: () => import("@/view/pages/vue-bootstrap/Navbar.vue")
                    },
                    {
                        path: "pagination",
                        name: "vue-bootstrap-pagination",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/Pagination.vue")
                    },
                    {
                        path: "pagination-nav",
                        name: "vue-bootstrap-pagination-nav",
                        component: () =>
                            import("@/view/pages/vue-bootstrap/PaginationNav.vue")
                    },
                    {
                        path: "notify-popover",
                        name: "vue-bootstrap-popover",
                        component: () => import("@/view/pages/vue-bootstrap/Popover.vue")
                    },
                    {
                        path: "notify-toasts",
                        name: "vue-bootstrap-toasts",
                        component: () => import("@/view/pages/vue-bootstrap/Toasts.vue")
                    },
                    {
                        path: "notify-tooltip",
                        name: "vue-bootstrap-tooltip",
                        component: () => import("@/view/pages/vue-bootstrap/Tooltip.vue")
                    },
                    {
                        path: "progress",
                        name: "vue-bootstrap-progress",
                        component: () => import("@/view/pages/vue-bootstrap/Progress.vue")
                    },
                    {
                        path: "progress-spinner",
                        name: "vue-bootstrap-spinner",
                        component: () => import("@/view/pages/vue-bootstrap/Spinner.vue")
                    },
                    {
                        path: "table",
                        name: "vue-bootstrap-table",
                        component: () => import("@/view/pages/vue-bootstrap/Table.vue")
                    },
                    {
                        path: "tabs",
                        name: "vue-bootstrap-tabs",
                        component: () => import("@/view/pages/vue-bootstrap/Tabs.vue")
                    }
                ]
            },
            {
                path: "/vuetify",
                name: "vuetify",
                component: () => import("@/view/pages/vuetify/Vuetify.vue"),
                children: [
                    {
                        path: "alerts",
                        name: "vuetify-alerts",
                        component: () => import("@/view/pages/vuetify/Alerts.vue")
                    },
                    {
                        path: "avatars",
                        name: "vuetify-avatars",
                        component: () => import("@/view/pages/vuetify/Avatars.vue")
                    },
                    {
                        path: "badges",
                        name: "vuetify-badges",
                        component: () => import("@/view/pages/vuetify/Badges.vue")
                    },
                    {
                        path: "buttons",
                        name: "vuetify-buttons",
                        component: () => import("@/view/pages/vuetify/Buttons.vue")
                    },
                    {
                        path: "calendars",
                        name: "vuetify-calendars",
                        component: () => import("@/view/pages/vuetify/Calendars.vue")
                    },
                    {
                        path: "cards",
                        name: "vuetify-cards",
                        component: () => import("@/view/pages/vuetify/Cards.vue")
                    },
                    {
                        path: "chips",
                        name: "vuetify-chips",
                        component: () => import("@/view/pages/vuetify/Chips.vue")
                    },
                    {
                        path: "dialog",
                        name: "vuetify-dialog",
                        component: () => import("@/view/pages/vuetify/Dialog.vue")
                    },
                    {
                        path: "forms-autocompletes",
                        name: "vuetify-autocompletes",
                        component: () =>
                            import("@/view/pages/vuetify/forms/Autocompletes.vue")
                    },
                    {
                        path: "forms-file-inputs",
                        name: "vuetify-file-inputs",
                        component: () =>
                            import("@/view/pages/vuetify/forms/FileInputs.vue")
                    },
                    {
                        path: "forms",
                        name: "vuetify-forms",
                        component: () => import("@/view/pages/vuetify/forms/Forms.vue")
                    },
                    {
                        path: "forms-selection-controls",
                        name: "vuetify-selection-controls",
                        component: () =>
                            import("@/view/pages/vuetify/forms/SelectionControls.vue")
                    },
                    {
                        path: "forms-selects",
                        name: "vuetify-selects",
                        component: () => import("@/view/pages/vuetify/forms/Selects.vue")
                    },
                    {
                        path: "forms-textareas",
                        name: "vuetify-textareas",
                        component: () =>
                            import("@/view/pages/vuetify/forms/Textareas.vue")
                    },
                    {
                        path: "forms-text-fields",
                        name: "vuetify-text-fields",
                        component: () =>
                            import("@/view/pages/vuetify/forms/TextFields.vue")
                    },
                    {
                        path: "tables-simple-tables",
                        name: "vuetify-simple-tables",
                        component: () =>
                            import("@/view/pages/vuetify/tables/SimpleTables.vue")
                    },
                    {
                        path: "tables-data-tables",
                        name: "vuetify-data-tables",
                        component: () =>
                            import("@/view/pages/vuetify/tables/DataTables.vue")
                    },
                    {
                        path: "tabs",
                        name: "vuetify-tabs",
                        component: () => import("@/view/pages/vuetify/Tabs.vue")
                    },
                    {
                        path: "timelines",
                        name: "vuetify-timelines",
                        component: () => import("@/view/pages/vuetify/Timelines.vue")
                    },
                    {
                        path: "tooltips",
                        name: "vuetify-tooltips",
                        component: () => import("@/view/pages/vuetify/Tooltips.vue")
                    },
                    {
                        path: "treeview",
                        name: "vuetify-treeview",
                        component: () => import("@/view/pages/vuetify/Treeview.vue")
                    }
                ]
            },
            {
                path: "/custom-wizard",
                name: "wizard",
                component: () => import("@/view/pages/wizard/Wizard.vue"),
                children: [
                    {
                        path: "wizard-1",
                        name: "wizard-1",
                        component: () => import("@/view/pages/wizard/Wizard-1.vue")
                    },
                    {
                        path: "wizard-2",
                        name: "wizard-2",
                        component: () => import("@/view/pages/wizard/Wizard-2.vue")
                    },
                    {
                        path: "wizard-3",
                        name: "wizard-3",
                        component: () => import("@/view/pages/wizard/Wizard-3.vue")
                    },
                    {
                        path: "wizard-4",
                        name: "wizard-4",
                        component: () => import("@/view/pages/wizard/Wizard-4.vue")
                    }
                ]
            },
            {
                path: "/custom-plugins",
                name: "plugins",
                component: () => import("@/view/pages/plugins/Plugins.vue"),
                children: [
                    {
                        path: "cropper",
                        name: "cropper",
                        component: () => import("@/view/pages/plugins/Cropper.vue")
                    },
                    {
                        path: "treeselect",
                        name: "treeselect",
                        component: () => import("@/view/pages/plugins/Treeselect.vue")
                    }
                ]
            },
            {
                path: "/custom-pages",
                name: "custom-pages",
                component: () => import("@/view/pages/custom_pages/CustomPages.vue"),
                children: [
                    {
                        path: "profile",
                        name: "profile",
                        component: () => import("@/view/pages/custom_pages/Profile.vue")
                    }
                ]
            }
        ]
    },
    {
        path: "/custom-error",
        name: "error",
        component: () => import("@/view/pages/error/Error.vue"),
        children: [
            {
                path: "error-1",
                name: "error-1",
                component: () => import("@/view/pages/error/Error-1.vue")
            },
            {
                path: "error-2",
                name: "error-2",
                component: () => import("@/view/pages/error/Error-2.vue")
            },
            {
                path: "error-3",
                name: "error-3",
                component: () => import("@/view/pages/error/Error-3.vue")
            },
            {
                path: "error-4",
                name: "error-4",
                component: () => import("@/view/pages/error/Error-4.vue")
            },
            {
                path: "error-5",
                name: "error-5",
                component: () => import("@/view/pages/error/Error-5.vue")
            },
            {
                path: "error-6",
                name: "error-6",
                component: () => import("@/view/pages/error/Error-6.vue")
            }
        ]
    },
    {
        path: "/",
        component: () => import("@/view/pages/auth/login_pages/Login-1"),
        children: [
            {
                name: "login",
                path: "/login",
                component: () => import("@/view/pages/auth/login_pages/Login-1")
            },
            {
                name: "register",
                path: "/register",
                component: () => import("@/view/pages/auth/login_pages/Login-1")
            }
        ]
    },
    {
        path: "*",
        redirect: "/404"
    },
    {
        // the 404 route, when none of the above matches
        path: "/404",
        name: "404",
        component: () => import("@/view/pages/error/Error-1.vue")
    },
    {
        // the 404 route, when none of the above matches
        path: "/401",
        name: "401",
        component: () => import("@/view/pages/error/Error-1.vue")
    }
];


export default routes;
