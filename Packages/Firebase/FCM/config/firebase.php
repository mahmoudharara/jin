<?php

return [
  /**
   * firebase's project name
   * @author Amr
   */
  'project_name' => env('FIRESTORE_PROJECT_ID' , 'hadir-87fda'),
  /**
   * authentication credential
   * @author Amr
   */
  'auth' => [
    /**
     * the path of authentication file
     * @author Amr
     */
    'key' => storage_path('firebase'.DIRECTORY_SEPARATOR.env("FIRESTORE_KEY_PATH"))
  ],
  /**
   * Fcm properties
   * @author Amr
   */
  'FCM' => [
    /**
     * FCM scope
     * @author Amr
     */
    'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
    /**
     * FCM sending service properties
     * @author Amr
     */
    'service' => [
      /**
       * google could messaging url
       * @author Amr
       */
      'url' => env('FCM_MESSAGING_URL' , null),
      /**
       * google could messaging method
       */
      'method' => 'post'
    ],
    /**
     * default payload
     * @author Amr
     */
    'payload' => [
      /**
       * default data is binded with each notification data
       * @author Amr
       */
      'data' => [
        'sound' => 'audiomass_output'
      ]
    ]
  ]

];
