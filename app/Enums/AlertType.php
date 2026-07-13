<?php

namespace App\Enums;

enum AlertType: string
{
    case Temperature = 'temperature';
    case Expiry = 'expiry';
}
