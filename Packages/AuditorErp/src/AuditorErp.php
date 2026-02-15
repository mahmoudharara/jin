<?php


namespace AuditorErp;


//use GuzzleHttp\Client;
use AuditorErp\Traits\Base;
 use AuditorErp\Traits\Client;
use AuditorErp\Traits\Project;
use AuditorErp\Traits\Request;

class AuditorErp
{
  use Base,
    Client,
    Project,
    Request;
}
