<?php

namespace App\Models;

use InvalidArgumentException;

class FullTimeEmployee extends Employee{
    private float $baseSalary;
    private float $bonus;

public function __construct(string $id, string $name, float $baseSalary, float $bonus=0, ?string $createdAt=null){
    parent::__construct($id,$name,$createdAt);
    $this->baseSalary=$baseSalary;
    $this->bonus=$bonus;
    if($baseSalary<=0){
        throw new InvalidArgumentException('Luong co ban phai >0.');
    }
    if($bonus<0){
        throw new InvalidArgumentException('Thuong khong duoc am.');
    }
    
}
    public function getBaseSalary(): float{
        return $this->baseSalary;
    }
    public function getBonus(): float{
        return $this->bonus;
    }
    public function getType(): string{
        return 'fulltime';
    }
    public function calculateSalary(): float {
        return $this->baseSalary + $this->bonus;
    }
    public function toArray(): array{
        return [
            'type' => $this->getType(),
            'id' => $this->getId(),
            'name' => $this-> getName(),
            'baseSalary' => $this-> getBaseSalary(),
            'bonus' => $this->getBonus(),
            'createdAt' => $this-> getCreatedAt()
        ];
    }
}