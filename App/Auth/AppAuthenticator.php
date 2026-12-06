<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class AppAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $username, string $password): ?IIdentity
    {
        foreach (User::getAll() as $u) {
            if (strcasecmp($u->getMeno(), $username) === 0
                && password_verify($password, $u->getHesloHash())) {
                return new AppIdentity($u->getMeno(), $u->getRole());
            }
        }

        return null;
    }
}