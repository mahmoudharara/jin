export default [
    {
        component: 'input',
        model: 'text',
        label: 'text',
        multiLang: true,
        rules: {
            required: true,
        },
    },
    {
        component: 'image',
        model: 'image',
        label: 'image',
        image_url_option: 'image_url',
        rules: {
            required: true,
        },
        multiLang: true,
        styleAttribute: 'width:300px !important ;height : 300px !important',
    },
    {
        component: "switch",
        model: "active",
        label: "status",
    },
]