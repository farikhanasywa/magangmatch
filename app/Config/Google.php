<?php namespace Config;
use CodeIgniter\Config\BaseConfig;

class Google extends BaseConfig {
    public $clientID     = '684453079510-ti82jqpipfg8883cspjkjot5q6qi878d.apps.googleusercontent.com';
    public $clientSecret = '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';
    public $redirectUri  = 'http://localhost/magangmatch/auth/google/callback';
}
