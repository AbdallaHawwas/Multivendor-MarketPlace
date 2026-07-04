<?php

namespace App\Enums;

enum PromotionType: string
{
    case Featured = 'featured';
    case Bump = 'bump';
    case Highlight = 'highlight';
}
