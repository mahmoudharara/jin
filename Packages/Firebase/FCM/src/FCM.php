<?php


namespace Firebase\FCM;


use Firebase\FCM\Traits\Base;
use Firebase\FCM\Traits\Client;
use Firebase\FCM\Traits\Project;
use Firebase\FCM\Traits\Request;

class FCM
{
  use Base, Project, Client, Request;


//  function send()
//  {
////    $this->initClient();
////    $client = new \Google_Client();
////
////// Authentication with the GOOGLE_APPLICATION_CREDENTIALS environment variable
////    $client->useApplicationDefaultCredentials();
////
////// Alternatively, provide the JSON authentication file directly.
////    $client->setAuthConfig(config('firebase.auth.key'));
////
////// Add the scope as a string (multiple scopes can be provided as an array)
////    $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
////
////// Returns an instance of GuzzleHttp\Client that authenticates with the Google API.
////    $httpClient = $client->authorize();
//
//// Your Firebase project ID
//    $project = "hadir-87fda";
//
//// Creates a notification for subscribers to the debug topic
//    $message = [
//      "message" => [
//        "topic" => "delivery",
//        "notification" => [
//          "body" => "This is an FCM notification message!",
//          "title" => "FCM Message",
//          'image' => 'http://tamam.am/casher/images/restaurant_logo.png'
//        ],
//        'android' => [
//          "notification" => [
//            "body" => "This is an FCM notification message for android!",
//            "title" => "FCM Message",
//            'image' => 'https://test.hadir-app.com/image/image_16230619531083829504.png'
//          ],
//          "data" => [
//            "body" => "This is an FCM notification message for android!",
//            "title" => "FCM Message",
//            'image' => 'https://test.hadir-app.com/image/image_16230619531083829504.png'
//          ],
//        ],
//        'apns' => [
//          'payload' => [
//            "aps" => [
//              'alert' => [
//                "body" => "This is an FCM notification message!",
//                "title" => "FCM Message",
//                'image' => 'https://test.hadir-app.com/image/image_16230619531083829504.png'
//              ]
//
//            ],
//          ]
//        ]
//      ]
//    ];
//
//// Send the Push Notification - use $response to inspect success or errors
//    $response =
//    $response = json_decode($response->getBody(), true);
//    dd($response);
//  }

}
