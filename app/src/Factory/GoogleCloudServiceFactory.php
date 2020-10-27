<?php

namespace App\Factory;

use Google_Exception;
use Google_Service_Storage;

class GoogleCloudServiceFactory
{

    /**
     * @param $config
     * @return Google_Service_Storage
     * @throws Google_Exception
     */
    public static function createService($config)
    {
        $client = new \Google_Client();

        $client->setAuthConfig($config['key_path_file']);
        $client->setScopes($config['scope']);

        return new Google_Service_Storage($client);
    }
}