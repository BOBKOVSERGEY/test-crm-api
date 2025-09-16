<?php

namespace App\Enums;

enum Role: string
{
    case Operator = 'operator';
    case Manager = 'manager';
}
