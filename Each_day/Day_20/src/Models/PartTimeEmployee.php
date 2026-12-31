<?php

namespace App\Models;

use InvalidArgumentException;

class PartTimeEmployee extends Employee{
    private float $hours;
    private float $hourlyRate;

    public function __construct(string $id, string $name, float $hours, float $hourlyRate, ?string $createdAt = null){
        parent::__construct($id, $name, $createdAt);
        if($hours <=0){
            throw new InvalidArgumentException('Số giờ làm phải >0.');
        }
        if($hourlyRate <=0){
            throw new InvalidArgumentException('Đơn giá giờ phải >0.');
        }
        $this->hours=$hours;
        $this->hourlyRate=$hourlyRate;
    }

    public function getHours(): float{
        return $this->hours;
    }
    public function getHourlyRate(): float{
        return $this->hourlyRate;
    }
    public function getType(): string{
        return 'parttime';
    }
    public function calculateSalary(): float{
        return $this->hours * $this->hourlyRate;
    }
    public function toArray(): array{
        return ['type'=>'parttime',
            'id' => $this->getId(),
            'name'=>$this->getName(),
            'hours'=>$this->getHours(),
            'hourlyRate'=>$this->getHourlyRate(),
            'createdAt'=>$this->getCreatedAt()
        ];
    }
}