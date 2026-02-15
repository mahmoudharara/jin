<?php

if (!function_exists('base_erp_send')){
    /**
     * @param $reference
     * @param $sending_method
     * @param $body
     * @param $data_type
     * @return mixed
     */
    function base_erp_send($reference, $sending_method , $body){

          return  \AuditorErp\Facade\AuditorErp::setBody($body)->setUrlReference($reference)
            ->setSendingMethod($sending_method)
            ->send()->getResponse();

    }
}

