📝 Task: Shopping Cart System

👉 আপনার কাজ হবে একটা ছোট্ট Shopping Cart System বানানো।

Step 1: Product Class

Product ক্লাস বানান।

property: name, price

method: getInfo() → return করবে "Product: {name}, Price: {price}"

Step 2: Cart Class

property: items = [] (array)

method:

addProduct(Product $product) → product cart এ যোগ করবে

showCart() → cart-এর সব product দেখাবে, সাথে total price দেখাবে

Step 3: Payment System (আগের মতো)

Interface: PaymentGateway (pay, refund)

Abstract Class: Payment (currency + getCurrency())

Implementations: Bkash, Nogad, Roket

Step 4: User Class

property: name, balance

method:

checkout(Cart $cart, PaymentGateway $gateway)

cart-এর total price বের করবে

যদি balance >= total → payment করবে

balance কম হলে → "Insufficient balance" return করবে

Step 5: Demo Run

কিছু Product বানান (Book, Pen, Laptop ইত্যাদি)

একটা Cart বানান, কিছু product add করুন

একটা User বানান, যার balance আছে

user → cart checkout করবে → কোনো একটা payment gateway দিয়ে (Bkash বা Nogad বা Roket)

🎯 Expected Output (example)
Product: Book, Price: 500
Product: Pen, Price: 100
Total: 600

Rahim paid 600 BDT by Bkash
Remaining balance: 9400
