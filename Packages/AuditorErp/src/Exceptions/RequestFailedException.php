<?php


namespace AuditorErp\Exceptions;


class RequestFailedException extends \Exception
{
    protected $message = 'Message has not been sent successfully, so you called a wrong method';
}
