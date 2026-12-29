<?php

namespace App\Enums;

enum Settings: string
{
    case CURRENCY = 'currency';
    case LOADING_CIRCLE = 'loading_circle';
    case LAST_DEPLOY_TIME = 'last_deploy_time';
    case LAST_DEPLOY_VERSION = 'last_deploy_version';
}
