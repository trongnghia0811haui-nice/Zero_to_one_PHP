<?php

namespace App\Contracts;

interface Exportable{
    public function toArray(): array;
}
