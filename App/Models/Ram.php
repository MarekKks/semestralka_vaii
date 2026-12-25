<?php

namespace App\Models;

use Framework\Core\Model;


Class Ram extends Model {
    protected static ?array $fillable = ["name", "price", "manufacturer_id", "memory_type_id"]; //

    protected ?int $id = null;
    protected ?string $name = null;
    protected ?float $price = null;
    protected ?int $manufacturer_id = null;
    protected ?int $memory_type_id = null;

    public function getId() : ?int {
        return $this->id;
    }

    public function getName() : ?string {
        return $this->name;
    }

    public function getPrice() : ?float {
        return $this->price;
    }

    public function getManufacturerId() : ?int {
        return $this->manufacturer_id;
    }

    public function getMemoryTypeId() : ?int {
        return $this->memory_type_id;
    }

    public function setName(?string $name) : void {
        $this->name = $name;
    }

    public function setPrice(?float $price) : void {
        $this->price = $price;
    }

    public function setManufacturerId(?int $id) : void {
        $this->manufacturer_id = $id;
    }

    public function setMemoryTypeId(?int $id) : void {
        $this->memory_type_id = $id;
    }
}
?>