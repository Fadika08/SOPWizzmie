<?php

namespace App\Enums;

enum SopAudienceScope: string
{
    case ALL = 'all';

    case PRODUCTION = 'production';

    case OPERATIONAL = 'operational';

    case CUSTOM = 'custom';
}
