export default [
    {
        component: 'input',
        model: 'name',
        label: 'name',
        rules: {
            required: true,
        },

    },

    {
        component: 'input',
        model: 'email',
        label: 'email',
        rules: {
            required: true,
        },

    },  {
        component: 'input',
        model: 'password',
        label: 'password',
        rules: {
            required: false,

        },

    },
    {
        component: 'tree',
        model: 'countries',
        label: 'countries',
        option_name: 'locale_name',
        option_value: 'id',
        "search-nested": true,
        multiple: true,
        endPoint: {route: 'country.index', params: {no_pagination: true}},
        rules: {
            required: true,
        },
    },
    // {
    //     component: 'tree',
    //     model: 'role_id',
    //     label: 'role',
    //     option_name: 'name',
    //     option_value: 'id',
    //     "search-nested": true,
    //     multiple: false,
    //     endPoint: {route: 'role.index', params: {no_pagination: true}},
    //     rules: {
    //         required: true,
    //     },
    // },





]
