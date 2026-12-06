<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected ?int $id = null;
    protected ?string $meno = null;
    protected ?string $heslo_hash = null;
    protected ?string $role = 'user';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMeno(): ?string
    {
        return $this->meno;
    }

    public function setMeno(?string $meno): void
    {
        $this->meno = $meno;
    }

    public function getHesloHash(): ?string
    {
        return $this->heslo_hash;
    }

    public function setHesloHash(?string $heslo_hash): void
    {
        $this->heslo_hash = $heslo_hash;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function setRole(?string $role): void
    {
        $this->role = $role;
    }
}