<?php

namespace App\Models;

use Framework\Core\Model;

Class Manufacturer extends Model {

    protected ?int $id = null;
    protected ?string $name = null;

    public function getId() : ?int {
        return $this->id;
    }

    public function getName() : ?string {
        return $this->name;
    }

}


?>