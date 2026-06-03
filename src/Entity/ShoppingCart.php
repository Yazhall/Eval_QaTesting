<?php

namespace App\Entity;
use App\Entity\Article;
use InvalidArgumentException;

class ShoppingCart
{
    private array $Articles = [];
    private float $totalPriceBrut = 0;
    private float $totalPriceNet = 0;

    private String $Status = "OPEN";
    private float $remise = 0;
    private array $historique= [];
    public function __construct(){}

    public function getArticle():array{
        return $this->Articles;
    }
    public function AddArticle($Article):void{
        if($this->Status== "VALIDATED"){
            throw new InvalidArgumentException("panier invalide");
        }
        if($this->Status== "LOCKED"){
            throw new InvalidArgumentException("panier invalide");
        }

        $this->Articles[] = $Article;
    }
    public function SetStatus(string $status):void{
        if($this->Status== "LOCKED"){
            throw new InvalidArgumentException("Status Locked le panier ne peut plus etre modifier");
        }
        $this->Status = $status;
    }
    public function getTotalBrut():float{
        foreach($this->Articles as $Article){
            $this->totalPriceBrut += $Article->getPrice();
        }
        return $this->totalPriceBrut;
    }
    public function hasSpecialArticle():bool{
        foreach($this->Articles as $Article){
            if($Article->getType() === "SPECIAL"){
                return true;
            }
        }
        return false;
    }

    public function getStatus(): string
    {
        return $this->Status;

    }
    public function AddHistorique(DiscountRecord $record):void
    {
        $this->historique[] = $record;

    }
    public function getHistorique():array{
        return $this->historique;
    }
}
