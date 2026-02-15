<template>
    <div>
        <div class="row">
            <div class="col-md-12">
                <KTCodePreview :lang="true" v-bind:title="pageTitle">
                    <template v-slot:preview>
                        <ValidationObserver ref="observer" v-slot="{valid , validate }" slim>
                            <c-form :submit_loading="is_form_loading" :valid="valid" :inputs="inputs"
                                    @change="updateForm" :oldValue="oldValue" @submit="validate().then(formSubmit)">
                                <template v-slot:[`after_inputs`]="{properties}">
                                    <b-row>
                                        <div v-for="(permissionGroup ,index) in permissions" class="col-4">
                                            <v-card min-height="500px" class="mx-auto">
                                                <v-list flat subheader three-line>
                                                    <v-subheader>{{__trans(permissionGroup.key)}}</v-subheader>
                                                    <v-list-item-group multiple active-class="">
                                                        <v-list-item
                                                                :key="`list_${child.value}_${index}_${j}`"
                                                                v-for="(child , j) in __getChildren(permissionGroup)">
                                                            <template v-slot:default="{ active }">
                                                                <v-list-item-action>
                                                                    <v-checkbox v-model="form.permissions[child.index]"
                                                                                :key="`checkbox_${child.value}_${index}_${j}`"
                                                                                @change="checkboxChanges($event,child)"
                                                                                :value="child.value"
                                                                                :input-value="active"></v-checkbox>
                                                                </v-list-item-action>

                                                                <v-list-item-content>
                                                                    <v-list-item-title>
                                                                        {{__trans(child.label)}}
                                                                    </v-list-item-title>
                                                                    <v-list-item-subtitle>
                                                                        {{__trans(child.label)}}
                                                                    </v-list-item-subtitle>
                                                                </v-list-item-content>
                                                            </template>
                                                        </v-list-item>
                                                    </v-list-item-group>
                                                </v-list>
                                            </v-card>
                                        </div>
                                    </b-row>
                                </template>
                                <validation-watcher :valid="valid" @validationObserver="validationObserver"
                                                    @onValidChanged="onValidChanged"/>
                            </c-form>
                        </ValidationObserver>
                    </template>
                </KTCodePreview>
            </div>
        </div>
    </div>
</template>

<script>
    import {SET_BREADCRUMB} from "@/core/services/store/breadcrumbs.module";
    import inputs from './partials/inputs';
    import permissions from './partials/permissions';
    import {formBuilder} from "../../../mixins";

    export default {
        mixins: [formBuilder],
        data() {
            return {
                inputs,
                redirect_to: {name: 'role.all'},
                resource: 'role',
                title_key: 'name',
                permissions
            }
        },
        methods: {
            onCreated() {
                this.form.permissions = [];
                this.$store.dispatch(SET_BREADCRUMB, [
                    {title: "Vuetify", route: "alerts"},
                    {title: "Form Inputs & Control", route: "autocompletes"},
                    {title: "Fileinptus"}
                ]);
            },
            __getChildren(permission) {
                return permission.children;
            },
            __isChecked(key) {
                return !!_.find(this.form.permissions, function (permission) {
                    return permission.value === key;
                })
            },
            checkboxChanges(event, child) {
                console.log('checkboxChanges', event, child)
                // if (!this.__isChecked(event))
                //     this.form.permissions.push(event);
                // else

            }
            ,
            afterFetch({data}) {
                /* @Todo, you can override the method then customize it as you want */
                let array = [];
                let _this = this;
                _.forEach(data.data.permissions, function (permission) {
                    let tmp = _.find(_this.computedPermissions, function (computedPermission) {
                        return permission === computedPermission.value;
                    });
                    if (tmp)
                        array[tmp.index] = tmp.value;
                });
                console.log('computedPermissions', this.computedPermissions,array);

                this.$set(this.form, 'permissions', array);
            }
            ,
        },
        computed: {
            computedPermissions() {
                let array = [];
                _.forEach(permissions, function (permission) {
                    if (permission.children)
                        array.push(...permission.children);
                })
                return array;
            }
        }
    };
</script>
