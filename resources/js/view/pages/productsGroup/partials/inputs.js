export default [
    {
        component: 'input',
        model: 'name',
        label: 'name',
        rules: {
            required: true,
        },
        multiLang: true,
    },
    {
        component: 'text-area',
        model: 'description',
        label: 'description',
        rules: {
            required: true,
        },
        multiLang: true,
    },
    {
        component: 'image',
        model: 'image',
        label: 'image',
        image_url_option : 'image_url',
        rules: {
            required: true,
        },
        styleAttribute :'width:250px !important ;height : 250px !important',
    },





]
