<?php

namespace App\Auth;

use Framework\Core\IIdentity;

class AppIdentity implements IIdentity
{
    public function __construct(private string $name, private string $role)
    {
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getRole(): string
    {
        return $this->role;
    }
}