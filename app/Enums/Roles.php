<?php

namespace App\Enums;

enum Roles: string
{
    case ROOT = 'root';
    case CUSTOMER = 'customer';
    case VISITOR = 'visitor';
    case DRIVER = 'driver';
}
