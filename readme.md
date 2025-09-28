# OOP + Interface + Abstract Class + Polymorphism মিলিয়ে আরও একটি প্র্যাকটিস টাস্ক

# Task: Online Payment System
## Scenario:

আপনি একটি অনলাইন পেমেন্ট সিস্টেম বানাচ্ছেন যেখানে বিভিন্ন পেমেন্ট মাধ্যম থাকবে: 
### Bkash, Nogod, Rocket।

 - সব পেমেন্ট মাধ্যম একই interface implement করবে। 
 - কিছু shared functionality থাকতে পারে abstract class এ।
 - আমরা Polymorphism ব্যবহার করে সব payment method একসাথে handle করব।

### Requirements:

1. Interface: PaymentGateway

   - Method: pay($amount)

   - Method: refund($amount)


2. Abstract Class: Payment

  - Property: $currency

  - Method: getCurrency() (normal method)

3. Abstract Method: transactionFee($amount)

   - Child Classes:

   - Bkash, Nogod, Rocket → implements PaymentGateway and extends Payment

4. Polymorphism:

  - একটি array তে সব payment method রাখবেন

  - foreach loop দিয়ে pay(), refund() এবং transactionFee() call করবেন


## Extra Challenge:

প্রতিটি child class এ transactionFee আলাদা হবে।

 - Bkash: 1%

 - Nogod: 1.5%

 - Rocket: 2%

💡 Tips:

- Abstract class শুধু common property + method রাখবে।

- Interface enforce করবে pay এবং refund অবশ্যই child class implement করতে হবে।

- Polymorphism দেখাবে একই array থেকে সব payment method handle হচ্ছে।
# paymentGateway-oop-php
