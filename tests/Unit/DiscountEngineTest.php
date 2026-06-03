<?php

namespace App\Tests\Unit;

use App\Entity\Article;
use App\Entity\ShoppingCart;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use App\Service\DiscountEngine;

class DiscountEngineTest extends TestCase
{
    public function testDiscount5percent():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",110.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(104.5, $result);

    }
    public function testDiscount8percent():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",320.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(294.4, $result);

    }
    public function testDiscount8percentIfEqual300Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",300.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(285.0, $result);

    }

    public function testDiscount10percent():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",550.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(495.00, $result);

    }
    public function testDiscountUnder100Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",90.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(90.00, $result);

    }

    public function testDiscountEquals100Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",100.00,"STANDARD");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(100.00, $result);
    }
    public function testDiscountSpecialUnder100Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",90.00,"SPECIAL");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(87.30, $result);

    }
    public function testDiscountSpecialSuppAt100Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",120.00,"SPECIAL");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame( 110.4, $result);

    }
    public function testDiscountSpecialSuppAt500Dollars():void{
        $ShoppingCart = new ShoppingCart();
        $article = new Article(1,"toto",550.00,"SPECIAL");
        $ShoppingCart->addArticle($article);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(451.00, $result);

    }
    public function testIf4AtricleIdem():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"STANDARD");
        $article3 = new Article(3,"toto",12.00,"STANDARD");
        $article4 = new Article(4,"toto",13.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $ShoppingCart->addArticle($article4);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(36.00, $result);
    }
    public function testIf5AtricleIdem():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"STANDARD");
        $article3 = new Article(3,"toto",12.00,"STANDARD");
        $article4 = new Article(4,"toto",13.00,"STANDARD");
        $article5 = new Article(5,"toto",14.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $ShoppingCart->addArticle($article4);
        $ShoppingCart->addArticle($article5);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(50.00, $result);
    }
    public function testIf4AtricleIdemAnd1Other():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"STANDARD");
        $article3 = new Article(3,"toto",12.00,"STANDARD");
        $article4 = new Article(4,"toto",13.00,"STANDARD");
        $article5 = new Article(5,"Tata",14.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $ShoppingCart->addArticle($article4);
        $ShoppingCart->addArticle($article5);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(50.00, $result);
    }
    public function testIf3AtricleIdem():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"STANDARD");
        $article3 = new Article(3,"toto",12.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(33.00, $result);
    }
    public function testIfAtricleClearance():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",120.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"CLEARANCE");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(125.00, $result);
    }
    public function testIfAllAtricleClearance():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"CLEARANCE");
        $article2 = new Article(2,"tata",11.00,"CLEARANCE");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(21.00, $result);
    }
    public function testIfAllAtricleClearanceAnd1Special():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",10.00,"CLEARANCE");
        $article2 = new Article(2,"tata",11.00,"CLEARANCE");
        $article3 = new Article(3,"toto",12.00,"SPECIAL");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(32.64, $result);
    }
    public function testIfAtricleClearanceover3():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",120.00,"CLEARANCE");
        $article2 = new Article(2,"toto",11.00,"CLEARANCE");
        $article3 = new Article(3,"toto",12.00,"CLEARANCE");
        $article4 = new Article(4,"toto",13.00,"CLEARANCE");
        $ShoppingCart->addArticle($article1);
        $ShoppingCart->addArticle($article2);
        $ShoppingCart->addArticle($article3);
        $ShoppingCart->addArticle($article4);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(145.00, $result);
    }
    public function testIfRemisOver30percent():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",550.00,"SPECIAL");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyManualDiscount($ShoppingCart, 0.35);
        $this->assertSame(385.00, $result);
    }
    public function testIfRemisUnder30percent():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",100.00,"SPECIAL");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyManualDiscount($ShoppingCart, 0.20);
        $this->assertSame(80.00, $result);
    }
    public function testIfRemisover25percentCartIsValedated():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",100.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyManualDiscount($ShoppingCart, 0.26);
        $this->assertSame(74.00, $result);
        $this->assertSame('VALIDATED', $ShoppingCart->getStatus());
    }
    public function testIfRemisEqual25percentCartIsValedated():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",100.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyManualDiscount($ShoppingCart, 0.25);
        $this->assertSame(75.00, $result);
        $this->assertSame('OPEN', $ShoppingCart->getStatus());
    }
    public function testIfCartIsValedatedImpossibleToAddArticle():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",100.00,"STANDARD");
        $article2 = new Article(2,"toto",11.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyManualDiscount($ShoppingCart, 0.26);
        $this->assertSame(74.00, $result);
        $this->assertSame('VALIDATED', $ShoppingCart->getStatus());
        $this->expectException(InvalidArgumentException::class);
        $ShoppingCart->addArticle($article2);

    }
    public function testHistoriqueAfterAplly5percent():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",110.00,"STANDARD");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(104.50, $result);
        $historique = $ShoppingCart->getHistorique();
        $this->assertCount(1, $ShoppingCart->getHistorique());
        $this->assertSame('APPLIED', $historique[0]->getResult());
    }
    public function testChronoHistorique():void{
        $ShoppingCart = new ShoppingCart();
        $article1 = new Article(1,"toto",120.00,"SPECIAL");
        $ShoppingCart->addArticle($article1);
        $DiscountEngine = new DiscountEngine();
        $result = $DiscountEngine->applyDiscount($ShoppingCart);
        $this->assertSame(110.40, $result);
        $historique = $ShoppingCart->getHistorique();
        $this->assertCount(2, $ShoppingCart->getHistorique());
        $this->assertSame('remis de base', $historique[0]->getNamerules());
        $this->assertSame('remis Special', $historique[1]->getNamerules());
    }




}
