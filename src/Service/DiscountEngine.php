<?php

namespace App\Service;
use \App\Entity\DiscountRecord;
use App\Entity\Article;
use App\Entity\ShoppingCart;

class DiscountEngine
{
    public function applyDiscount(ShoppingCart $ShoppingCart): float
    {
        $totalClearance = 0.0;
        foreach ($ShoppingCart->getArticle() as $article){
            if ($article->getType() == "CLEARANCE"){
                $totalClearance += $article->getPrice();
            }
        }
        $totalbrut = $ShoppingCart->getTotalBrut() - $totalClearance;
        $totalnet = $totalbrut;
        $groups =[];
        foreach ($ShoppingCart->getArticle() as $article) {
            $key = $article->getlabel().'_' .$article->gettype();
            $groups[$key][] = $article;
        }
        foreach ($groups as $group) {
            if (count($group) > 3) {
                usort($group, function ($a, $b) {
                    return $a->getPrice() <=> $b->getPrice();
                });
                $totalbrut = $totalbrut - $group[0]->getPrice();
                $totalnet = $totalbrut;
            }
        }


        if( $totalbrut > 500.00 ){
            $totalnet = $totalnet - ($totalbrut * 0.10);
            $record = new DiscountRecord(
                'remis + de 500',
                'Total > 500.00',
                '-10%',
                'APPLIED'
            );
            $ShoppingCart->AddHistorique($record);
        }elseif ( $totalbrut > 300.00 ){
            $totalnet = $totalnet - ($totalbrut * 0.08);
            $record = new DiscountRecord(
                'remis + de 300',
                'Total > 300.00',
                '-8%',
                'APPLIED'
            );
            $ShoppingCart->AddHistorique($record);
        }elseif ( $totalbrut > 100.00 ){
            $totalnet = $totalnet - ($totalbrut * 0.05);
            $record = new DiscountRecord(
                'remis de base',
                'Total > 100.00',
                '-5%',
                'APPLIED'
            );

            $ShoppingCart->AddHistorique($record);
        }else{

            $record = new DiscountRecord(
                'Aucune remie',
                'Total < 100.00',
                '0%',
                'REFUSED'
            );
            $ShoppingCart->AddHistorique($record);
        }
        if ($ShoppingCart->hasSpecialArticle()){
            if ($totalbrut > 500.00){
                $totalnet = $totalnet - ($totalbrut * 0.08);
                $record = new DiscountRecord(
                    'remis Special',
                    'Total > 500.00',
                    '-8%',
                    'APPLIED'
                );
                $ShoppingCart->AddHistorique($record);
            }else{
                $totalnet = $totalnet - ($totalbrut * 0.03);
                $record = new DiscountRecord(
                    'remis Special',
                    'Total <= 500.00',
                    '-3%',
                    'APPLIED'
                );
                $ShoppingCart->AddHistorique($record);

            }
        }

        $totalnet += $totalClearance;
        return $totalnet;
    }

    public function applyManualDiscount(ShoppingCart $ShoppingCart, float $Discount): float{
        $totalbrut = $ShoppingCart->getTotalBrut();

        if ($Discount > 00.30){
            $Discount = 00.30;
        }
        if ($Discount > 00.25){
            $ShoppingCart->SetStatus("VALIDATED");
        }
        return $totalbrut - ($totalbrut * $Discount);

    }


}
