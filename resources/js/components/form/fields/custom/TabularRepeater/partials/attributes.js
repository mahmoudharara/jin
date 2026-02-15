export const props = {
    properties: {
        required: true,
    },
    validation: {
        required: false,
    },
    oldValue: {
        required: true,
    }
};

export let data = function () {
    return {
        resource: '',
        fields: Array.from(this.properties.inputs),//;JSON.parse(JSON.stringify()),
        DELIMITER: '($@)',
        input: [],
        values: [],
        inputs$: [],
        key: 'keys',

        // data$: this.input
    }
}
