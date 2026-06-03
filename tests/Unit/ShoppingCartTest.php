<?php

namespace App\Tests\Unit;
use App\Entity\Article;
use App\Entity\ShoppingCart;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;
class ShoppingCartTest extends TestCase
{
    public function testShoppingCartValid():void{
        $id = 1;
        $label = "toto";
        $price = 100;
        $type = "STANDARD";
        $article = new Article($id,$label,$price,$type);
        $cart =new ShoppingCart();
        $cart->AddArticle($article);
        $this->assertContains($article, $cart->getArticle());
    }
    public function testShoppingCartInvalidbyValidated():void{
        $id = 1;
        $label = "toto";
        $price = 100;
        $type = "STANDARD";
        $article = new Article($id,$label,$price,$type);
        $cart =new ShoppingCart();
        $cart->SetStatus("VALIDATED");
        $this->expectException(InvalidArgumentException::class);
        $cart->AddArticle($article);
    }
    public function testShoppingCartInvalidbyLocked():void{
        $id = 1;
        $label = "toto";
        $price = 100;
        $type = "STANDARD";
        $article = new Article($id,$label,$price,$type);
        $cart =new ShoppingCart();
        $cart->SetStatus("LOCKED");
        $this->expectException(InvalidArgumentException::class);
        $cart->AddArticle($article);
    }
    public function testShoppingCartInvalidbyLocked2():void{
        $id = 1;
        $label = "toto";
        $price = 100;
        $type = "STANDARD";
        $article = new Article($id,$label,$price,$type);
        $cart =new ShoppingCart();
        $cart->AddArticle($article);
        $cart->SetStatus("LOCKED");
        $this->expectException(InvalidArgumentException::class);
        $cart->SetStatus("OPEN");
    }

}
