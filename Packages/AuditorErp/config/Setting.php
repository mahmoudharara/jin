<?php


return [
    /**
     * authentication attributes
     * @author
     */
    'auth' => [
        /**
         * package's Api key
         * @author
         */
        'user' => env('ERP_USER', 'Admin'),
        /**
         * package's Api key
         * @author
         */
        'password' => env('ERP_PASS', '1010'),
    ],
    /**
     * api's list of services
     * @author
     */
    'services' => [
        /**
         * sending endpoint
         * @author
         */
        'sending' => [
            /**
             * Request URL
             * @author
             */
            'url' => 'http://meratmanzelapi.auditorerp.cloud',

        ]
    ],
    /**
     * body's static attributes
     * @author
     */
    'body' => [

    ],
    'response_type' => env('ERP_RESPONSE_TYPE', 'json'),
];
