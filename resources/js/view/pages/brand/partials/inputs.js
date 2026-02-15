export default [
    {
        component: 'input',
        model: 'name',
        label: 'name',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'image',
        model: 'image',
        label: 'image',
        image_url_option : 'image_url',
        rules: {
            required: false,
        },
        class : "col-md-6",
        styleAttribute :'width:250px !important ;height : 250px !important',
    },





]
