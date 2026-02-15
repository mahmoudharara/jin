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
    // {
    //     component: 'date',
    //     model: 'date',
    //     label: 'name',
    //     options: {
    //         format: 'YYYY-MM-DD',
    //         useCurrent: false,
    //     },
    //     rules: {
    //         required: true,
    //     },
    // },
    {
        component: 'image',
        model: 'image',
        label: 'image',
        image_url_option : 'image_url',
        rules: {
            required: true,
        },
        class : "col-md-6",
        multiLang: false,
        styleAttribute :'width:250px !important ;height : 250px !important',
    },





]
