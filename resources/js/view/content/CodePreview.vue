<template>
    <KTCard ref="preview" v-bind:title="title" v-bind:example="true" :class="{'p-0': isList}">
        <template v-slot:title v-if="hasTitleSlot">
            <h3 class="card-title">
                <slot name="title"></slot>
            </h3>
        </template>
        <template v-slot:toolbar>
            <div class="kt-portlet__head-wrapper">
                <a href="javascript:;" @click="goBack" v-if="!showCreateOnly" class="btn btn-clean btn-icon-sm">
                    {{$t('back')}}
                    <i class="la la-long-arrow-left"></i>
                </a>
                <div class="dropdown dropdown-inline" v-if="!showCreateOnly  && !hideButtons">
                    <router-link v-if="hasAddButton" :to="{name : createRoute}" type="button"
                                 class="btn btn-primary btn-icon-sm"
                                 data-toggle="dropdown"
                                 aria-haspopup="true" aria-expanded="false">
                        {{$t('add_new')}}
                        <i class="flaticon2-plus"></i>
                    </router-link>
                </div>

                <div class="dropdown dropdown-inline" v-if="showCreateOnly && !hideButtons">
                    <button type="button"
                            class="btn btn-brand2 btn-icon-sm"
                            @click="createBtn" aria-haspopup="true" aria-expanded="false">
                        <i class="flaticon2-plus"></i>
                        <!-- {{$t('add_new')}} -->
                    </button>
                </div>

            </div>
        </template>
        <template v-slot:body>
            <slot name="preview"></slot>
        </template>
    </KTCard>
</template>

<script>
    import KTCard from "@/view/content/Card.vue";
    import KTLayoutExamples from "@/assets/js/layout/extended/examples.js";

    export default {
        name: "KTCodePreview",
        props: {
            lang: {
                required: false,
                default: false
            },

            title: {
                type: String,
                default: 'Title'
            },
            showActions: {
                required: false,
                default: false
            },
            hideButtons: {
                required: false,
                default: false
            },
            showCreateOnly: {
                required: false,
                default: false
            },
            endpointResource: {
                required: false,
                default: ''
            },
            buttonRoute: {
                required: false,
            }
        },
        data() {
            return {
                tabIndex: 0,
                isOpen: false,
                code5: {
                    selected1: "radio1",
                    selected2: "radio1",
                    selected3: "radio1",
                    options: [
                        {text: "العربية", value: "radio1"},
                        {text: "الإنجليزية", value: "radio2"},
                        {text: "التركية", value: "radio4"}
                    ]
                }

            };
        },
        components: {
            KTCard
        },
        mounted() {
            // init example codes
            this.$nextTick(() => {
                KTLayoutExamples.init([this.$el]);
                const hljs = this.$el.querySelectorAll(".hljs");
                hljs.forEach(hl => {
                    hl.classList.add(`language-${hl.classList[1]}`);
                    hl.classList.remove("hljs");
                });
            });
        },
        methods: {
            goBack() {
                let _this = this;
                // let query = JSON.parse(JSON.stringify(this.$route.query));
                // query['from_preview'] = 1 ;
                // this.$router.replace({query});
                this.$router.go(-1);
            },

            /**
             * Set current active on click
             * @param event
             */
            setActiveTab(event) {
                // get all tab links
                const tab = event.target.closest('[role="tablist"]');
                const links = tab.querySelectorAll('[data-toggle="tab"]');
                // remove active tab links
                for (let i = 0; i < links.length; i++) {
                    links[i].classList.remove("active");
                }

                // set current active tab
                event.target.classList.add("active");

                // set clicked tab index to bootstrap tab
                this.tabIndex = parseInt(event.target.getAttribute("data-tab"));
            }
        },
        computed: {
            currentResource: function () {
                return this.currentRouteName.split('.', 1);
            },
            currentRouteName: function () {
                return (this.$route.name) ? (this.$route.name) : '';
            },
            createRoute: function () {
                return this.buttonRoute ? this.buttonRoute : `${this.currentResource}.create`;
            },
            editRoute: function () {
                return `${this.currentResource}.edit`;
            },
            hasAddButton: function () {
                return (this.currentRouteName !== this.createRoute) && this.currentRouteName !== this.editRoute && this.currentRouteName !== 'category.list';
            },
            /**
             * Check if has title
             * @returns {boolean}
             */
            hasTitleSlot() {
                return !!this.$slots["title"];
            },

            /**
             * Check if code only has one, exclude the tabs
             * @returns {boolean}
             */
            hasSingleCodeType() {
                let exist = 0;
                ["html", "js", "scss"].forEach(type => {
                    if (this.$slots.hasOwnProperty(type)) {
                        exist++;
                    }
                });
                return exist === 1;
            },

            /**
             * Custom generate codes
             * @returns {boolean}
             */
            hasGeneralCode() {
                return !!this.$slots["code"];
            },

            /**
             * Check if has JS code slot
             * @returns {boolean}
             */
            hasJsCode() {
                return !!this.$slots["js"];
            },

            /**
             * Check if has SCSS code slot
             * @returns {boolean}
             */
            hasScssCode() {
                return !!this.$slots["scss"];
            },

            /**
             * Check if has HTML code slot
             * @returns {boolean}
             */
            hasHtmlCode() {
                return !!this.$slots["html"];
            },

            isList() {
                return this.$route.name && ((this.$route.name).includes('all') || (this.$route.name).includes('previous')
                    || (this.$route.name).includes('today') || (this.$route.name).includes('tomorrow'));
            }
        }
    };
</script>
