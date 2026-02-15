export default [
    {
        component: 'input',
        model: 'name',
        label: 'category.name',
        rules: {
            required: false,
        },
        multiLang: true,
    },
    {
        component: 'image',
        model: 'image_large',
        label: 'image_large',
        image_url_option : 'image_large_url',
        rules: {
            required: false,
        },
        class : "col-md-6",
        styleAttribute :'width:250px !important ;height : 250px !important',
    },
    {
        component: 'image',
        model: 'image_small',
        label: 'image_small',
        image_url_option : 'image_small_url',
        class : "col-md-6",
        rules: {
            required: false,
        },
        styleAttribute :'width:150px  !important ;height : 150px  !important',
    },

]
