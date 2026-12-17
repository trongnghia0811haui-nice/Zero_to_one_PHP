<?php
class Employee
{
private string $id;
private string $name;
private int $age;
private float $baseSalary;

    public function __construct(string $id, string $name, int $age, float $baseSalary){
        $this->id=$id;
        $this->name=$name;
        $this->setAge($age);
        $this->setBaseSalary($baseSalary);
    }

    public function getId(){
        return $this->id;
    }
    public function getName(){
        return $this->name;
    }
    public function getAge(){
        return $this->age;
    }
    public function getBaseSalary(){
        return $this->baseSalary;
    }


    public function setAge(int $age):void{
            if($age<18){
                throw new InvalidArgumentException('Tuoi phai tu 18 tro len.');
            }
            $this->age=$age;
   
    }

    public function setBaseSalary(float $baseSalary):void{
        if($baseSalary<=0){
            throw new InvalidArgumentException('Lương cơ bản phải > 0.');
        }
                    $this->baseSalary=$baseSalary;    
    }
}
