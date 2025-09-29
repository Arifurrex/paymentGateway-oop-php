<?php

// product  class
class Product{
   
    public $name;
    public $price;


    public function __construct($name,$price)
    {
        $this->name=$name;
        $this->price=$price;
    }

    public function getInfo(){
        return "{$this->name} price is {$this->price} ";
    }
}


//  cart class
class Cart{

    public $items =[];

    /**
     * add product in cart using dependency injection
     *  which product i will buy i will add this in list ;
     * */ 
    public function addProduct(Product $product){
         
        // push product object to items array
        $this->items[] = $product;

        return $this->items;
    }

    // will show all product that i want to buy .with product name and price 
    public function showCart(){

        foreach($this->items as $item){

            echo "{$item->name} price is {$item->price}\n";
        }
    }

}

// create cart
$c = new Cart();

// create products
$product1 = new Product('fresh oil', 1220);
$product2 = new Product('apple', 200);

// add products to cart
$c->addProduct($product1);
$c->addProduct($product2);

// show cart
$c->showCart();

print_r($c);

// interface class 
interface  PaymentGateway1{
    
    public function pay();
    public function refund();
}


// abstract class

abstract class Payment{
   
    public $currency = "BDT";

    abstract function getCurrency($currency);

}


// Bkash
class Bkash extends Payment implements PaymentGateway1{

    public function getCurrency($currency)
    {
        return $this->currency=$currency;
    }

    public function pay(){
        
        return "you pay";
    }

    public function refund()
    {
        return "you return";
    }
     
}

// nogad
class Nogad extends Payment implements PaymentGateway1{

    public function getCurrency($currency)
    {
        return $this->currency=$currency;
    }

    public function pay(){
        
        return "you pay";
    }

    public function refund()
    {
        return "you return";
    }
     
}

// user

class User{

    public $name;
    public $balance;

    public function checknout(Cart $cart, PaymentGateway1 $gateway){
     
        
    }
}



?>