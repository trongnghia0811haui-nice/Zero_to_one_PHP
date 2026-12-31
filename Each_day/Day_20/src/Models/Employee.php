<?php

namespace App\Models;

use App\Contracts\Exportable;
use App\Traits\Timestampable;
use InvalidArgumentException;

abstract class Employee implements Exportable{
    use Timestampable;
    protected string $id;
    protected string $name;

    public function __construct(string $id, string $name, ?string $createdAt=null){
        $id = trim($id);
        $name = trim($name);
        if($id===''||$name===''){
            throw new InvalidArgumentException("Nhập lại id và họ tên.");
        }
        $this->id=$id;
        $this->name=$name;
        $this->initTimestamp($createdAt);
    }

    public function getId(): string{
        return $this->id;
    }

    public function getName():string{
        return $this->name;
    }

    abstract public function calculateSalary(): float;
    abstract public function getType(): string;

}