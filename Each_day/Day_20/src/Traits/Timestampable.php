<?php

namespace App\Traits;

trait Timestampable{
    protected string $createdAt='';
    protected function initTimestamp(?string $createdAt=null): void{
        $this->createdAt=$createdAt ?? date('Y-m-d H:i:s');
    }
    public function getCreatedAt(): string{
        return $this->createdAt;
    }
}