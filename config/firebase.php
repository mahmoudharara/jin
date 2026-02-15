<?php
 return [
  /**
   * firebase's project name
   * @author Amr
   */
  'project_name' => env('FIRESTORE_PROJECT_ID' , 'pazar-4dc91'),
  /**
   * authentication credential
   * @author Amr
   */
  'auth' => [
    /**
     * the path of authentication file
     * @author Amr
     */
    'key' =>app('path')."/".'Firebase/pazar-4dc91-firebase-adminsdk-cza9k-6d48ec0646.json'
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
      'url' => 'https://fcm.googleapis.com/v1/projects/'.env('FIRESTORE_PROJECT_ID' , 'pazar-4dc91').'/messages:send',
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
