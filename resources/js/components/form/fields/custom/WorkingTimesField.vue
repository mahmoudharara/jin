<template>
    <ValidationProvider :vid="properties.model" :name="properties.model" :rules="properties.rules"
                        v-slot="{ invalid , errors , validated}">

        <v-expansion-panels
                v-model="panel"
                multiple>
            <v-expansion-panel>
                <v-expansion-panel-header>
                    <v-checkbox v-on:click.stop v-model="is_today" :value="1" label="التوصيل اليوم"></v-checkbox>
                </v-expansion-panel-header>
                <v-expansion-panel-content>

                    <div class="row" v-for="(item,index) in todayItems">
                        <div class="col-4">
                            <v-checkbox :value="getValue(item,index,'today')" v-model="today[item.id]['id']"
                                        @change="onInputChanged('today',item.id,'id',$event)"
                                        :label="item.time"></v-checkbox>
                        </div>
                        <div class="col-8">
                            <b-form-input v-model.number="today[item.id]['value']" type="number"
                                          @input="onInputChanged('today',item.id,'value',$event)"
                                          :key="`${item.id}_child_input`"></b-form-input>
                        </div>
                    </div>
                </v-expansion-panel-content>
            </v-expansion-panel>

            <v-expansion-panel>
                <v-expansion-panel-header>
                    <v-checkbox
                            v-on:click.stop v-model="is_tomorrow" :value="1"
                            label="التوصيل غداً"
                    ></v-checkbox>
                </v-expansion-panel-header>
                <v-expansion-panel-content>

                    <div class="row" v-for="(item,index) in tomorrowItems">
                        <div class="col-4">
                            <v-checkbox :value="getValue(item,index,'tomorrow')" v-model="tomorrow[item.id]['id']"
                                        @change="onInputChanged('tomorrow',item.id,'id',$event)"
                                        :label="item.time"></v-checkbox>
                        </div>
                        <div class="col-8">
                            <b-form-input v-model.number="tomorrow[item.id]['value']" type="number"
                                          @input="onInputChanged('tomorrow',item.id,'value',$event)"
                                          :key="`${item.id}_child_input`"></b-form-input>
                        </div>
                    </div>

                    <!--<div class="row" v-for="(item,index) in tomorrowItems">-->
                        <!--<div class="col-4">-->
                            <!--<v-checkbox :value="getValue(item,index,'tomorrow')" v-model="tomorrow[item.id]['id']"-->
                                        <!--:label="item.time"></v-checkbox>-->
                        <!--</div>-->
                        <!--<div class="col-8">-->
                            <!--<b-form-input v-model.number="tomorrow[item.id]['value']" type="number"-->
                                          <!--:key="`${item.id}_child_input`"></b-form-input>-->
                        <!--</div>-->
                    <!--</div>-->

                </v-expansion-panel-content>
            </v-expansion-panel>

        </v-expansion-panels>

        <c-error :invalid="invalid" :validated="validated" :errors="errors" :properties="properties"/>
    </ValidationProvider>
</template>

<script>
    import {input} from '../../../../mixins/fields'

    export default {
        name: "WorkingTimesField",
        mixins: [input],
        data() {
            return {
                is_today: false,
                is_tomorrow: false,
                input: [],
                today: [],
                tomorrow: [],
                items: [],
                temp: [],
                DELIMITER: "%$",
                data: {}
            }
        },
        methods: {

            generateInput(item, row, attribute) {
                return {
                    model: `${this.DELIMITER}${item.key}${this.DELIMITER}${row.id}${attribute}`
                }
            },
            getInputValue(item, attr, index, type) {
                if (type === 'today') {
                    if (!(this.today && this.today[index]))
                        this.today[index] = {};
                    return _.get(this.today[index], attr);

                } else {
                    if (!(this.tomorrow && this.tomorrow[index]))
                        this.tomorrow[index] = {};
                    return _.get(this.tomorrow[index], attr);
                }
            },
            onInputChanged(item, id, attr, newval) {
                if (item === 'today') {
                    if (!(this.today && this.today[id]))
                        this.today[id] = {
                            id: null,
                            value: null
                        };
                } else {
                    if (!(this.tomorrow && this.tomorrow[id]))
                        this.tomorrow[id] = {
                            id: null,
                            value: null
                        };
                }

                if (item === 'today') {
                    let today = JSON.parse(JSON.stringify(this.today));
                    today[id][attr] = newval;
                    this.$set(this.today, today);

                } else {
                    let tomorrow = JSON.parse(JSON.stringify(this.tomorrow));
                    tomorrow[id][attr] = newval;

                    this.$set(this.tomorrow, tomorrow);
                }
                this.$commit(this.computedInput);

                console.log('onInputChanged', item, id, attr, newval, item[id][attr]);

            },
            // onInputChanged(item, attr, index, type, $event) {
            //     console.log('onInputChanged', item, $event)
            //     if (type === 'today') {
            //         if (!(this.today && this.today[index]))
            //             this.today[index] = {};
            //         this.$set(this.today[index], attr, $event);
            //     } else {
            //         if (!(this.tomorrow && this.tomorrow[index]))
            //             this.tomorrow[index] = {};
            //         this.$set(this.tomorrow[index], attr, $event);
            //     }
            //
            // },
            extract([beg, end]) {
                const matcher = new RegExp(`${beg}(.*?)${end}`, 'gm');
                const normalise = (str) => str.slice(beg.length, end.length * -1);
                return function (str) {
                    return str.match(matcher).map(normalise);
                }
            },
            onInputCreated() {
                // alert('fff');
                this.fetchWorkingTimes();

                // this.$root.$on('form-changes', function (model, value) {
                //     if (!model.includes(this.DELIMITER)) return;
                //
                //     let key = model.includes('today') ? 'today' : 'tomorrow';
                //
                //     console.log('DELIMITER', value, key);
                //
                // }.bind(this));
            },
            fetchWorkingTimes() {
                let _this = this;
                _this.request(
                    _this.route('location.working_times', _this.$route.params.id ? _this.$route.params.id : 0),
                    {},
                    function ({data}) {
                        _this.items = data.data;
                    },
                    function ({data}) {

                    },
                    function () {

                    }
                );
            },
            prepareData(val) {

            },
            getValue(item, index, type) {
                if (type === 'today') {
                    if (!(this.today && this.today[item.id]))
                        this.today[item.id] = {
                            id: null,
                            value: null
                        };
                } else {
                    if (!(this.tomorrow && this.tomorrow[item.id]))
                        this.tomorrow[item.id] = {
                            id: null,
                            value: null
                        };
                }

                return item.id;
            }


        },
        computed: {
            todayItems() {
                return _.get(this.items[0], 'children');
            },
            tomorrowItems() {
                return _.get(this.items[1], 'children');
            },
            computedDeliveryItems() {
                let _this = this;
                return _.map(_this.items, function (item) {
                    // item.name = _this.__trans(item.name);
                    // item.children = _.map(JSON.parse(JSON.stringify(item.children)), function (child) {
                    //     child.name = child.time;
                    //     child.id = `${item.key}::${child.id}`;
                    //     return child;
                    // });
                    return item
                });
            },
            computedInput() {
                // _.forEach(_this.temp, function (item, key) {
                //         if (item.includes(_this.DELIMITER))
                //             result[item.split(_this.DELIMITER)[0]].push({
                //                 id: parseInt(item.split(_this.DELIMITER)[1]),
                //                 value: parseInt(_this.input[item])
                //             });
                //         else
                //             result[item === 'today' ? 'is_work_time_today' : 'is_work_time'] = 1;
                //     }
                // );
                return {
                    today: this.today.filter(function (e) {
                        return e
                    }),
                    tomorrow: this.tomorrow.filter(function (e) {
                        return e
                    }),
                    // today : this.today,
                    // tomorrow : this.tomorrow,
                    is_work_time: this.is_tomorrow ? 1 : 0,
                    is_work_time_today: this.is_today ? 1 : 0,
                };

            }

        },
        watch: {
            'is_today': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    // alert('ff')

                    this.$commit(this.computedInput);
                },
                deep: true,
                immediate: true
            },
            'is_tomorrow': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    this.$commit(this.computedInput);
                },
                deep: true,
                immediate: true
            },
            'today': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    // alert('ff')
                    console.log('this.computedInput', this.computedInput)
                    this.$commit(this.computedInput);
                },
                deep: true,
                immediate: true
            },
            'tomorrow': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    this.$commit(this.computedInput);
                },
                deep: true,
                immediate: true
            },
            'input': {
                handler: function (val, oldVal) {
                    /**
                     * Here we emit the changes in the global instance to give
                     * the others the ability to listen to the select's changes
                     * @author WeSSaM
                     */
                    // console.log('computedInput' ,val)
                    // alert('input')
                    this.$commit(this.computedInput);
                },
                deep: true,
                immediate: true
            },
            'oldValue': {
                handler: async function (val, oldVal) {
                    /**
                     * set the old value to the current input
                     * @author WeSSaM
                     */
                    let _this = this;
                    console.log('parsingOldValue working', val[this.field]);
                    let $value = val[this.field];

                    if (!$value) return;

                    let today = [];
                    let tomorrow = [];
                    _.forEach($value.today, function (item) {
                        today[item.id] = item;
                    }.bind(this));

                    _.forEach($value.tomorrow, function (item) {
                        tomorrow[item.id] = item;
                    }.bind(this))
                    _this.$set(_this, 'today', today);
                    _this.$set(_this, 'tomorrow', tomorrow);
                    _this.$set(_this, 'is_today', $value.is_work_time_today);
                    _this.$set(_this, 'is_tomorrow', $value.is_work_time);

                    // _this.$set(_this, 'tomorrow', $value.tomorrow)
                    // _this.today = $value.today;
                    // _this.tomorrow = $value.tomorrow;
                    console.log('$value $value', $value);
                    // if ($value) {
                    //     // alert('hhhh');
                    //     _this.temp = [];
                    //     let input = [];
                    //     if ($value.is_work_time)
                    //         _this.temp.push("tomorrow");
                    //
                    //     if ($value.is_work_time_today)
                    //         _this.temp.push("today");
                    //
                    //     await _.forEach($value.today, function (item) {
                    //         console.log('this is temp forEach today', _this.temp);
                    //
                    //         _this.temp.push(`today${_this.DELIMITER}${item.id}`)
                    //         input[`today${_this.DELIMITER}${item.id}`] = item.value;
                    //     });
                    //
                    //     await _.forEach($value.tomorrow, function (item) {
                    //         console.log('this is temp forEach tomorrow', _this.temp);
                    //
                    //         _this.temp.push(`tomorrow${_this.DELIMITER}${item.id}`)
                    //         input[`tomorrow${_this.DELIMITER}${item.id}`] = item.value;
                    //     });
                    //
                    //     console.log('this is temp', _this.temp);
                    //
                    //     // setTimeout(function () {
                    //
                    //     // Array.assign(_this.input, input);
                    //     // Array.assign(_this.temp, temp);
                    //     // _this.$set(_this, 'input', input);
                    //     // _this.$set(_this, 'temp', temp);
                    //     // }, 600)
                    // }

                },
                deep: true,
                immediate: true,
            },

        }
    }
</script>

<style>
    .v-treeview-node__children {
        width: 60% !important;
    }

    .v-input.theme--light.v-input--selection-controls.v-input--checkbox {
        margin-top: 20px !important;
    }
</style>
