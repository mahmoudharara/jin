export let methods = {
    /**
     * add new row to the field list
     * @private
     * @author WeSSaM
     */
    __newRow() {
        this.fields.push(this.row$)
    },
    /**
     * remove row from the field list
     * @param index
     * @private
     * @author WeSSaM
     */
    __removeRow(index) {
        this.fields.splice(index, 1)
        // this.fields = _.remove(this.fields, function (array, i) {
        //     console.log('_.remove', array, i);
        //     return i !== index;
        // });

        this.__removeData(index);
        this.$root.$emit('row-removed', this.properties.model, this.inputs$);
        console.log('this.fieldssss', index, this.fields, this.inputs$)
        // this.$emit('change', this.inputs$);
        // this.$root.$emit('form-changes', this.properties.model, this.inputs$);
    },
    __removeData(index) {
        if (this.inputs$.length < index)
            return

        this.inputs$.splice(index, 1)
        this.$emit('change', this.inputs$);
        this.$root.$emit('form-changes', this.properties.model, this.inputs$);

    },
    /**
     * repeat rows according to the number
     * of data
     *
     * @private
     * @author WeSSaM
     */
    __repeatRows() {
        let numberOfFields = this.data$.length - this.fields.length
        for (let counter = 0; counter < numberOfFields; counter++) {
            this.__newRow();
        }
    },
    /**
     * this method returns the data for each row
     * @param index
     * @return {null|*}
     * @private
     * @author WeSSaM
     */
    __getRowData(index) {
        let row = this.rowData$[index];
        if (row == undefined || row == null)
            return {}
        return this.rowData$[index];

    },

    __getDelimiter() {
        return this.properties.hasOwnProperty('delimiter') ? `(#${this.properties.delimiter}#)` : this.DELIMITER;
    },
    __updatedModels(item, index) {
        let tempItem = {}

        for (let key in item) {
            console.log('iteminrepeater', item)
            tempItem[key + this.__getDelimiter() + index] = item[key];
        }
        // this.$set(this.$rows, index, tempItem);
        return tempItem;
    },
    __generateKey(field, index) {
        console.log("__generateKey", field)
        let tempField = Object.assign({}, field)//JSON.parse(JSON.stringify(field))
        tempField['model'] = `${tempField.model + this.__getDelimiter() + index}`;
        console.log("__generateKey22", tempField)
        return tempField;
    },
    __commit(object) {
        // console.log('beforeCommit ' + object.model, this.input, object)
        // console.log('beforeCommit ', this.input, object,this.inputs$)
        // this.input[0]['quantity'] = 100;
        // if (object.name) {
        let ref = (object.model).split(this.__getDelimiter());
        // console.log('refer ', ref, object.name)
        if (this.inputs$[ref[1]] == undefined) {
            this.inputs$[ref[1]] = {};
        }
        this.inputs$[ref[1]][ref[0]] = object.value;
        this.key += '1'
        // this.$emit('change', this.inputs$);
        // this.$root.$emit('form-changes', this.properties.model, this.inputs$);
        // this.$root.$emit('form-changes', this.properties.model, val);
        // }

        // console.log('beforeCommit 1', this.inputs$[ref[1]][ref[0]], object.value);

        // this.$emit('change', this.properties.model, this.inputs$);
        // this.$commit(this.input);

        // console.log('afterCommit ', this.input)

    },
    /**
     *  check if sub label existed
     *
     * @param field
     * @return {boolean}
     * @private
     * @author WeSSaM
     */
    __hasSubLabel(field) {
        return field.hasOwnProperty('sub_label')
    },
    /**
     * get the sub label
     * @param field
     * @return {{}|sub_label|{name, style, class}}
     * @author WeSSaM
     */
    getSubLabel(field) {
        if (!this.__hasSubLabel(field))
            return {};
        return field.sub_label;
    },
    /**
     * do the action user want
     * @param field
     * @author WeSSaM
     */
    subLabelAction(field) {
        let action = this.getSubLabel(field).handler;
        if (action && action instanceof Function)
            action.call(this, field)
    }
}

export let watch = {
    'oldValue': {
        handler: function (val, oldVal) {
            console.log('input-old-value', val[this.properties.model])
            let object = JSON.parse(JSON.stringify(val[this.properties.model] ? val[this.properties.model] : []));
            this.input = object;
            this.inputs$ = JSON.parse(JSON.stringify(val[this.properties.model] ? val[this.properties.model] : []));


            // this.$emit('change', JSON.parse(JSON.stringify(this.inputs$)));
            console.log('oldValue-repeater', val)
            this.resource = val.request_id;

            // this.$commit(this.input);

            this.__repeatRows();

            console.log('input-old-value', val[this.properties.model])

        },
        deep: true,
        immediate: true,
    },
    'inputs$': {
        handler: function (val, oldVal) {
            // console.log('form-changes-inputs$', val)
            this.$emit('change', val);
            this.$root.$emit('form-changes', this.properties.model, val);
            // Bus.$emit(this.properties.model, val);
        },
        deep: true,
        immediate: true,
    },
}

export let computed = {
    /**
     * this is the data repeater receives from
     * the from
     * @return {*}
     * @author WeSSaM
     */
    data$: function () {
        if (this.fields.length === 0)
            return [];
        console.log('data$', this.input)
        return this.input;
    },
    /**
     * repeater's row with its inputs
     * @return {*}
     * @author WeSSaM
     */
    row$: function () {
        try {
            return this.fields[0];
        } catch (e) {
        }
    },
    rowData$: function () {

        console.log('this.fields', this.fields, this.data$.map(this.__updatedModels))
        return this.data$.map(this.__updatedModels)
    },
    // rowData: function () {
    //     return this.rowData$;
    // }
    onInputCreated() {

    },
    isShowOnly() {
        return this.properties && this.properties.show_only;
    },
    labelInputs: function () {
        return _.filter(this.fields[0], function (field) {
            return field.component === 'label';
        });
    }

};
