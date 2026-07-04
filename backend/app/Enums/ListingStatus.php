<?php

namespace App\Enums;

enum ListingStatus: string
{
    case Pending = 'pending';
    case Active = 'active';
    case Expired = 'expired';
    case Sold = 'sold';
    case Rejected = 'rejected';
}
