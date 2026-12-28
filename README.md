# DCIT 201 – Assignment 2 (PHP OOP)

- **Name:** Opoku Sampene Douglas
- **Student ID:** 22465582
- **Repository:** https://github.com/Douge-1905/dcit201-assignment2-php-22465582

## How to run

You need **PHP 8.1 or later** (the code uses readonly properties and enums).
Each question runs on its own from the command line. From the top folder of the repository:

```
cd q1-encapsulation
php index.php
```

```
cd q2-inheritance
php index.php
```

```
cd q3-polymorphism
php index.php
```

```
cd q4-abstraction
php index.php
```

---

## Question 1: Encapsulation (Student Academic Record)

### Output

```
Created record for 'Ama Mensah' (ID 10234567)

--- Adding scores ---
[PASS] Add DCIT 201 = 85 -> true
[PASS] Add DCIT 203 = 72.5 -> true
[PASS] Add MATH 121 = 58 -> true
[PASS] Add STAT 111 = 40 -> true
[PASS] Add DCIT 205 = 105 (above 100) -> false
[PASS] Add DCIT 205 = -5 (below 0) -> false
[PASS] Add DCIT 201 = 90 (duplicate course) -> false
[PASS] Add 'dcit201' = 70 (bad format) -> false
[PASS] Add 'DCIT 20' = 70 (bad format) -> false

--- Scores, average and grades ---
Course count: 4
Score for DCIT 203: 72.5
Average: 63.88
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 121: D+
Grade for STAT 111: F
Grade for DCIT 999: N/A
Average with no scores: 0

--- Things that must fail ---
[PASS] Empty name rejected: Name cannot be empty
[PASS] $scores cannot be accessed: Cannot access private property StudentRecord::$scores
[PASS] $studentId cannot be changed: Cannot modify readonly property StudentRecord::$studentId
[PASS] Invalid student ID rejected: Student ID must be exactly 8 digits, got '1234'

Final: Ama Mensah (10234567) - average 63.88
```

### private vs readonly

- **private** controls *who can access* a property: only code inside the class
  can read or write it. Code outside the class cannot even read it.
- **readonly** controls *how many times it can be written*: it can be set once
  (in the constructor) and never changed again, by anyone, even inside the class.
  It says nothing about who can read it.

### Why $studentId is public readonly but $scores is private

`$studentId` is not secret: other code needs to read it (to display it, look the
student up, etc.), so it is **public**. But it must never change once the record
exists, so it is **readonly**. Public + readonly means "anyone can read it,
nobody can change it", and there is no need for a getter.

`$scores` must follow rules: a course code in the right format, a score from 0
to 100, no duplicates. If it were public (even readonly), outside code could
read the whole array and, if not readonly, write anything into it, skipping
every check. Making it **private** forces every change to go through
`addScore()`, which checks the rules, and every read to go through
`getScore()`, `getAverage()` and `getGrade()`.

---

## Question 2: Inheritance (Campus Shop Products)

### Output

```
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 | Expires: 2026-12-20
Bluetooth Speaker (EL-001) - GHS 350.00 | Warranty: 6 months
Campus Phone X1 (EL-002) - GHS 2500.00 | Warranty: 12 months | Storage: 128GB

--- Expiry check (today is 2026-12-28) ---
Jasmine Rice 5kg expired? no
Fresh Milk 1L expired? yes

--- 10% discount on the phone (inherited applyDiscount) ---
Before: Campus Phone X1 (EL-002) - GHS 2500.00 | Warranty: 12 months | Storage: 128GB
After:  Campus Phone X1 (EL-002) - GHS 2250.00 | Warranty: 12 months | Storage: 128GB

--- Is a SmartPhone a Product? ---
$phone instanceof SmartPhone: true
$phone instanceof ElectronicItem: true
$phone instanceof Product: true
get_parent_class($phone): ElectronicItem
get_parent_class('ElectronicItem'): Product
$rice instanceof ElectronicItem: false
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is declared **protected** in `Product`. Protected members can be used
inside the class itself *and* inside every class that extends it, so
`SmartPhone` (which extends `ElectronicItem`, which extends `Product`) can use
`$this->name`.

`$sku` is declared **private** in `Product`. Private members belong only to the
class that declares them; subclasses do not inherit access to them. Inside
`SmartPhone`, `$this->sku` does not refer to Product's property (PHP would
report it as undefined). A subclass must use the public method `getSku()`.

### Trying to override getSku() in FoodItem

I added this method to `FoodItem`:

```php
public function getSku(): string
{
    return 'FOOD-' . parent::getSku();
}
```

Error:

```
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line 39
```

**Explanation:** `getSku()` is declared `final` in `Product`. A final method
cannot be overridden by any subclass, so PHP stops with a fatal error as soon
as it loads `FoodItem`. This guarantees that every product reports its real
stock code and no subclass can change or fake it. I removed the method again
after testing.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output

```
--- Checkout of GHS 200 with each method ---
Amount: GHS 200.00 | Method: Mobile Money (MTN, 024****567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 4242 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Campus Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Other networks ---
Amount: GHS 50.00 | Method: Mobile Money (Telecel, 020****222) | Fee: GHS 0.50 | Total: GHS 50.50
Amount: GHS 50.00 | Method: Mobile Money (AirtelTigo, 027****444) | Fee: GHS 0.50 | Total: GHS 50.50

--- Invalid mobile money numbers ---
[PASS] Rejected: Phone number must be 10 digits starting with 0, got '02412345'
[PASS] Rejected: Phone number must be 10 digits starting with 0, got '2412345678'
[PASS] Rejected: Phone number must be 10 digits starting with 0, got '02412345ab'
```

### How checkout() gives a different result for each object

`checkout()` only knows that it has been given a `PaymentMethod`. It calls
`$method->getName()` and `$method->getFee($amount)`, which every payment class
must have because they all implement the interface. At run time PHP calls the
version of those methods that belongs to the **actual object** passed in: a
`MobileMoney` object works out 1%, a `CashPayment` object returns 0, and so on.
The code of `checkout()` never changes; the objects supply different behaviour.
This is run-time polymorphism.

### Adding a new payment type (e.g. a gift voucher)

**To add:** one new class, for example `GiftVoucher implements PaymentMethod`,
with its own `getName()` and `getFee()` (and a constructor for the voucher code).

**No need to change:** `checkout()`, the `PaymentMethod` interface, or any of
the existing payment classes. `checkout()` will accept the new class straight
away because it is a `PaymentMethod`.

---

## Question 4: Abstraction (Report Exporters)

### Output

```
--- CsvExporter (.csv) ---
Student ID,Name,Lab 1,Lab 2,Total
10234567,Ama Mensah,18,17,35
10234568,Kofi Boateng,15,19,34
10234569,Efua Owusu,20,16,36
10234570,Yaw Darko,12,14,26
Records: 4 | Generated on 2026-12-28
Saved to: output/lab-scores.csv

--- MarkdownExporter (.md) ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- | --- |
| 10234567 | Ama Mensah | 18 | 17 | 35 |
| 10234568 | Kofi Boateng | 15 | 19 | 34 |
| 10234569 | Efua Owusu | 20 | 16 | 36 |
| 10234570 | Yaw Darko | 12 | 14 | 26 |

_Records: 4 | Generated on 2026-12-28_
Saved to: output/lab-scores.md

--- Trying to instantiate the abstract class ---
[PASS] Cannot instantiate abstract class ReportExporter
```

The saved files are in [q4-abstraction/output](q4-abstraction/output).

### Why export() is final but formatHeader() and formatRow() are abstract

`export()` holds the **steps** that are the same for every format: build the
header from the keys of the first row, add one line per row, then add the
footer. Making it `final` means no subclass can change or break that order.

`formatHeader()` and `formatRow()` are the parts that **differ** between
formats (commas for CSV, pipes and a heading for Markdown). Making them
`abstract` means `ReportExporter` gives no version of its own, and every
subclass is forced to write them. So the base class fixes *what happens and
in which order*, and each subclass only decides *how it looks*.

### Interface vs abstract class vs trait

- **Interface (`Exportable`)**: the *contract*. It only says that an exporter
  has `export()` and `getFileExtension()`. `saveReport()` depends on this
  interface alone, so it works with any exporter.
- **Abstract class (`ReportExporter`)**: the *shared base*. It has real state
  (`$title`, `$date`), real code (`export()`, `formatFooter()`) and the abstract
  methods each format must fill in. It cannot be created on its own.
- **Trait (`Timestampable`)**: *reusable code* that is copied into a class.
  It gives `stamp()` without using up the class's single parent, and it could
  be added to any other class that needs timestamps, even one that is not an
  exporter.

---

## Use of AI tools

