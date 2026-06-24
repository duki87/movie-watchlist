<?php

namespace App\Enums;

enum WatchStatus:string
{
    case TO_WATCH='to_watch';
    case WATCHING='watching';
    case WATCHED='watched';
}
