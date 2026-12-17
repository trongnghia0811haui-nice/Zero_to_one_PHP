<?php
class Student
{
private string $id;
private string $name;
private array $scores;

public function __construct(string $id, string $name, array $scores){
    $this->id=$id;
    $this->name=$name;
    $this->scores=$scores;
}

public function getId(){
    return $this->id;
}
public function getName(){
    return $this->name;
}
public function getScores(){
    return $this->scores;
}

public function getAverageScore():float{
    return round(array_sum($this->scores)/count($this->scores), 2);
}

public function getRank():string{
    $avg=$this->getAverageScore();
    if($avg>=8.0){return 'Gioi';}
    elseif ($avg>=6.5){return 'Kha';}
    elseif($avg>=5.0){return 'Trung binh';}
    else{
        return 'Yeu';
    }
}
}
