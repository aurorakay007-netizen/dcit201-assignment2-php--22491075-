# PHP OOP Assignment

**Name:** Affram Kelvin Augustine Selorm  
**Student ID:** 22491075  
**Repository:** https://github.com/aurorakay007-netizen/dcit201-assignment2-php--22491075-.git

## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```
Record: 22491075 - Affram Kelvin Augustine Selorm
DCIT 201, 85 -> ADDED
DCIT 203, 72 -> ADDED
MATH 223, 64 -> ADDED
DCIT 205, 105 (above 100) -> REJECTED
DCIT 201, 90 (duplicate) -> REJECTED
dcit201, 70 (bad code) -> REJECTED
Courses: 3
Average: 73.67
DCIT 201 grade: A
DCIT 203 grade: B
MATH 223 grade: C
DCIT 205 grade: N/A
Caught: Name cannot be empty
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Answers

#### private and readonly

`private` controls **who** can access a property: only code inside the class.
The class itself can still change the value as often as it likes.

`readonly` controls **how often** a property can be set: once. After that nothing
can change it, not even the class. It says nothing about who can read it, which
is decided by `public`, `protected` or `private`.

`$studentId` is `public readonly` because other code needs to read it, and it
must never change after the record is created. No getter is needed.

`$scores` is `private` because outside code must not add or change scores
directly; that would skip the checks in `addScore()`. It cannot be `readonly`
because the class has to add to the array when new scores come in.

## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-11-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2,000.00 | Warranty: 24 months | Storage: 128 GB

Checked on 2026-12-29
FD-001: Not expired
FD-002: Expired

After 10% discount:
Galaxy A15 (PH-001) - GHS 1,800.00 | Warranty: 24 months | Storage: 128 GB

SmartPhone instanceof Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answers

#### Why SmartPhone can use $this->name but not $this->sku

`$name` is `protected`, so it is visible in `Product` and in every class that
inherits from it, including `SmartPhone` (through `ElectronicItem`).
`$sku` is `private`, so only code written inside `Product` can use it.
The object still stores the SKU, and `SmartPhone` reads it with the public
method `getSku()`.

#### Overriding getSku() in FoodItem

I added this to `FoodItem`:

```php
public function getSku(): string
{
    return "FOOD";
}
```

Error:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 16
```

`getSku()` is declared `final` in `Product`, so no subclass may override it.
PHP stops with a fatal error while loading the `FoodItem` class, before the
program creates any objects. This protects the SKU: every product returns the
value that `Product` stored.

## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1111 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### Answers

#### How checkout() gives different results

`checkout()` accepts any `PaymentMethod` and calls `getName()` and
`getFee()` on it. Each class has its own version of these methods, and PHP
chooses which one to run at run time, based on the actual object passed in. So
the same line, `$method->getFee($amount)`, gives 1% for mobile money, 2.5%
for a card, nothing for cash and GHS 3.50 for a bank transfer.

#### Adding a gift voucher

I would add a `GiftVoucher` class that implements `PaymentMethod`, with its
own `getName()` and `getFee()`, then load it and create an object where the
payment is chosen (here, `index.php`).

I would not need to change `checkout()`, the `PaymentMethod` interface or any
of the existing payment classes.

## Question 4: Abstraction

### How to run

```
cd q4-abstraction
php index.php
```

### Output

```
Student ID,Name,Score
10000001,Ama Mensah,85
10000002,Kofi Boateng,72
10000003,Efua Owusu,64

Records: 3 | Generated on 2026-12-29

Saved: output/lab_scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 10000001 | Ama Mensah | 85 |
| 10000002 | Kofi Boateng | 72 |
| 10000003 | Efua Owusu | 64 |

Records: 3 | Generated on 2026-12-29

Saved: output/lab_scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Answers

#### Why export() is final and formatHeader() and formatRow() are abstract

`export()` holds the steps every report follows: header, rows, footer. Making
it `final` stops a subclass from changing their order or leaving one out.
`formatHeader()` and `formatRow()` are the parts that differ between formats,
and `ReportExporter` has no sensible default for them. Making them `abstract`
forces every concrete exporter to write its own.

#### Interface, abstract class and trait

- The `Exportable` interface says **what** an exporter can do, with no code.
  `saveReport()` depends only on it, so it accepts any exporter.
- The `ReportExporter` abstract class holds what related exporters **share**:
  the title, date, footer and export steps. It cannot be instantiated.
- The `Timestampable` trait is a piece of **reusable code**. Any class can use
  it without inheriting from a common parent. It is not a type, so it cannot be
  used as a parameter type.

## Use of AI tools

I used Claude, an AI assistant made by Anthropic. I used it to help understand syntax, rules and also to make the README.md file look presentable.
