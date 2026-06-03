<?php

namespace App\Entity;

class DiscountRecord
{
    private String $namerules;
    private String $nameCondition;
    private String $effect;
    private String $result;


    public function __construct(string $namerules, string $nameCondition, string $effect, string $result)
    {
        $this->namerules = $namerules;
        $this->nameCondition = $nameCondition;
        $this->effect = $effect;
        $this->result = $result;
    }

    public function getNamerules(): string
    {
        return $this->namerules;
    }

    public function getNameCondition(): string
    {
        return $this->nameCondition;
    }

    public function getEffect(): string
    {
        return $this->effect;
    }

    public function getResult(): string
    {
        return $this->result;
    }

}
