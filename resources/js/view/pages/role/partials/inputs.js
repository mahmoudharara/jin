export default [
    {
        component: 'input',
        model: 'name',
        label: 'role.name',
        rules: {
            required: true,
        },
    },
    {
        component: 'text-area',
        model: 'description',
        label: 'role.description',
        rules: {
            required: false,
        },
    },
    // {
    //     component: 'checkbox',
    //     model: 'permissions',
    //     label: 'permissions',
    //     rules: {
    //         required: true,
    //     },
    // },
]
