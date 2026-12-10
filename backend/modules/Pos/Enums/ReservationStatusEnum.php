<?php

namespace Modules\Pos\Enums;

enum ReservationStatusEnum: string
{
    case Waiting = 'waiting';
    case Seated = 'seated';
    case Canceled = 'canceled';
    case Expired = 'expired';
}
