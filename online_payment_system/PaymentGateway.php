<?php

/**
 * চুক্তি/Contract তৈরি করা।
 * "তুমি যদি আমার সাথে কাজ করতে চাও, তাহলে এই method গুলো অবশ্যই implement করতে হবে।"
 * Interface কোনো property বা ready-made logic রাখতে পারে না।
 * 
 * 
 * 
 * */ 
interface PaymentGateway{
  
    public function pay($amount);
    public function refund($amount);

}

/**
 * চাইলে সবকিছু Abstract class-এই লিখে ফেলা যায়। কিন্তু interface আলাদা রাখার কারণ আছে।
 * 
 * 🔑 মূল কারণ
 * ১. Multiple inheritance সম্ভব নয়, কিন্তু multiple interface সম্ভব
 * PHP-তে তুমি একসাথে একটা মাত্র abstract class extend করতে পারো।
 * কিন্তু তুমি চাইলে অনেকগুলো interface implement করতে পারো।
 * 
 * 
*/
abstract class Payment{
     
    public $currency = "BDT";

    public function getCurrency(){
        return $this->currency;
    }
    
    abstract public function transaction($amount);
}


//  Bkash 

class Bkash extends Payment implements PaymentGateway{

    public function transaction($amount)
    {
        return "this $amount money is transaction by Bkash";
    }

    public function pay($amount){
        return "you have paid $amount by bksah";
    }

    public function refund($amount)
    {
        return "you have returned $amount by bkash";
    }
}



// Nogad

class Nogad extends Payment implements PaymentGateway{
    
    public function transaction($amount)
    {
        return "this $amount money is transaction by nogad";
    }

    public function pay($amount){
        return "you have paid $amount by nogad";
    }

    public function refund($amount)
    {
        return "you have returned $amount by nogad";
    }
}


//  Roket

class Roket extends Payment implements PaymentGateway{
    
    public function transaction($amount)
    {
        return "this $amount money is transaction by Roket";
    }

    public function pay($amount){
        return "you have paid $amount by Roket";
    }

    public function refund($amount)
    {
        return "you have returned $amount by Roket";
    }
}


// user
class User{
    
    public $name;
    public $balance;

    public function __construct($name,$balance)
    {
        $this->name=$name;
        $this->balance=$balance;
    }

    // // যেকোনো payment provider দিয়ে পেমেন্ট করা
    public function makePayment(PaymentGateway $gateway,$amount){

        if($this->balance < $amount){
            return "insufficient balance";
        }else{
            $this->balance -= $amount;
            return "{$this->name} paid $amount {$gateway->getCurrency()} | Remaining balance: {$this->balance}<br>" 
               . $gateway->pay($amount) . "<br>";
    }
        }
        

    public function refund($bkash,$amount){
        $this->balance += $amount;
        return $bkash->refund($amount);
    }
}

$user = new User('rahim',24000);
$bkash = new Bkash(0);
echo $user->makePayment($bkash,2000);
echo $user->refund($bkash,500);
echo $user->balance;


$payments = [
    $bkash1 = new bkash(3000),
    $nogad1 = new nogad(1433000),
    $roket1 = new Roket(40000)
];

// foreach ($payments as $payment){
//     echo $payment->transaction(1000);
//     echo $payment->pay(500);
//     echo $payment->refund(9000);
// }


?>