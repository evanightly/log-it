<?php

namespace App\Support;

use App\Traits\Enums\Arrayable;

enum RoleEnum: string
{
    use Arrayable;

    case SuperAdmin = 'SuperAdmin';
    case Admin = 'Admin';
    case User = 'User';
}
