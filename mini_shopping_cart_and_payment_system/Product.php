<?php

/**
 * 
 *  Product মানে একটি প্রোডাক্ট অবজেক্ট।
 *  প্রতিটি প্রোডাক্টের name আর price থাকবে।
 *  __construct() = যখন নতুন প্রোডাক্ট বানাবো, তখন নাম আর দাম সেট হবে।
 *  getInfo() = প্রোডাক্টের ইনফরমেশন টেক্সটে রিটার্ন করবে।
 *  👉 মনে রাখবেন: Product হল ব্লুপ্রিন্ট (ছাঁচ) আর new Product("pen",200) হল বাস্তব অবজেক্ট।
 * 
*/
class Product{
 
    public $name;
    public $price;

    public function __construct($name,$price)
    {
        $this->name = $name;
        $this->price = $price;
    }
    public function getInfo(){
        return "Product:{$this->name},Price:{$this->price}";
    }

}

class Cart{
  
    // items → এখানে সব প্রোডাক্ট রাখা হবে (অ্যারের মধ্যে অবজেক্ট আকারে)।
     public $items = [];
    
    // addProduct() → নতুন প্রোডাক্ট কার্টে যোগ করবে।
     public function addProduct(Product $product){
        $this->items[] = $product;
     }

    //  getTotal() → সব প্রোডাক্টের দাম যোগ করে টোটাল বের করবে।
     public function getTotal(){
        $total = 0;
        foreach($this->items as $item){
            $total += $item->price; 
        }
        return $total;
     }

    // showCart() → প্রোডাক্ট লিস্ট আর টোটাল দেখাবে।
     public function showCart(){

        $output = "";
        foreach($this->items as $item){
             $output .= "{$item->getInfo()}";
        };
        $output .= "total price is {$this->getTotal()}";
        return $output;
     }

}

Interface PaymentGateway{

    public function pay($amount);
    public function refund($amount);
}

abstract class Payment{

    public  $currency = "BDT";

    public function getCurrency($currency){
        return $this->currency =$currency;
    }

    abstract public function transaction($amount);
}

class Bkash extends Payment implements PaymentGateway{

    public function pay($amount)
    {
        return "{$amount}{$this->currency} pay by Bkash";
    }

    public function refund($amount){
        return "{$amount}{$this->currency} is refund in your Bkash account";
    }

    public function transaction($amount)
    {
        return "your transaction is {$amount}";
    }
} 

class User {
    
    public $name;
    public $balance;

    public function __construct($name,$balance)
    {
        $this->balance=$balance;
        $this->name=$name;
    }
    public function checkout(Cart $cart, PaymentGateway $gateway){
        
        //  getTotal() → সব প্রোডাক্টের দাম যোগ করে টোটাল বের করবে।
        $total=$cart->getTotal();

        //  getTotal() → সব প্রোডাক্টের দাম যোগ করে টোটাল বের করবে।
        if($this->balance > $total){
            $this->balance -= $total;
            return "{$this->name} paid {$total} BDT. Remaining balance: {$this->balance}<br>"
               . $gateway->pay($total) . "<br>";
        }else{
            return "insufficient balance";
        }
    }
}



// products তৈরি
$products = [
    new Product('pen',200),
    new Product('pencil',1200),
];

// cart তৈরি
$cart=new Cart();

// সব প্রোডাক্ট কার্টে যোগ করা
foreach($products as $product){
   $cartItems = $cart->addProduct($product);
}

// কার্ট দেখানো
echo $cart->showCart();

$bkash=new Bkash();
$bkashPay=$bkash->pay(1200);
$bkash->refund(200);
$bkash->transaction(200);

$kahim=new User('karim',3000);
echo $kahim->checkout($cart,$bkash);
?>