# DCIT 201: Programming I - OOP in PHP

- **Name:** Samuel osei
- **Student ID:** 22467897
- **Repository:** https://github.com/oseies3646-stack/dcit201-assignment2-php-22467897.git

## How to run each question

Each question is in its own folder and starts from `index.php`. I used PHP 8.4 (it needs PHP 8.1 or newer because of `readonly` and `enum`). Every file starts with `declare(strict_types=1);`.

| Question | Command |
|---|---|
| Q1 Encapsulation | `cd q1-encapsulation` then `php index.php` |
| Q2 Inheritance | `cd q2-inheritance` then `php index.php` |
| Q3 Polymorphism | `cd q3-polymorphism` then `php index.php` |
| Q4 Abstraction | `cd q4-abstraction` then `php index.php` |

---

## Question 1: Encapsulation (Student Academic Record)

### Output

```text
Created: 22457035 - "Abena Serwaa"

--- Valid scores ---
Add DCIT 201 = 85.5: true
Add DCIT 203 = 72: true
Add MATH 121 = 58: true
Add UGRC 110 = 47: true
Add STAT 111 = 30: true
Courses: 5

--- Invalid scores (all should be false) ---
Add DCIT 205 = 101 (above 100): false
Add DCIT 205 = -5 (below 0): false
Add DCIT 201 = 90 (duplicate course): false
Add dcit 205 = 60 (small letters): false
Add DCIT205 = 60 (no space): false
Add DCIT 20 = 60 (only 2 digits): false
Courses (still the same): 5

--- Average and grades ---
Average: 58.5
DCIT 201 (85.5): A
DCIT 203 (72): B
MATH 121 (58): D+
UGRC 110 (47): E
STAT 111 (30): F
DCIT 999 (not added): N/A
Average with no scores: 0

--- Every grade boundary ---
Score 100: A
Score 80: A
Score 79: B+
Score 75: B+
Score 74: B
Score 70: B
Score 69: C+
Score 65: C+
Score 64: C
Score 60: C
Score 59: D+
Score 55: D+
Score 54: D
Score 50: D
Score 49: E
Score 45: E
Score 44: F
Score 0: F

--- Things that must fail ---
setName with spaces only: Name must not be empty.
Name is still: "Abena Serwaa"
New record with ID 1234567: Student ID must be exactly 8 digits.
New record with ID 123456789: Student ID must be exactly 8 digits.
New record with ID 1234abcd: Student ID must be exactly 8 digits.
Read $abena->scores: Cannot access private property StudentRecord::$scores
Write $abena->scores: Cannot access private property StudentRecord::$scores
Change $abena->studentId: Cannot modify readonly property StudentRecord::$studentId
Student ID is still: 22457035
```

### Private vs readonly

`private` controls **who can use** a property. Only code inside the class can read or change it. From outside, `$abena->scores` gives an error ("Cannot access private property"). Inside the class, the value can still be changed at any time.

`readonly` controls **whether it can change later**. The value is set once, in the constructor, and after that nobody can change it, not even the class itself. `$abena->studentId = '99999999'` gives "Cannot modify readonly property".

I made `$studentId` `public readonly` because other code needs to read the ID (to print it or find the student), but it should never change after the record is created. With `readonly`, making it public is safe, so I do not need a `getStudentId()` method.

I made `$scores` `private` because scores should only be added through `addScore()`. That method checks the course code, the 0 to 100 range and duplicates. If `$scores` were public, someone could write `$abena->scores['DCIT 201'] = 500;` and skip all those checks. I did not make it `readonly` because scores have to change every time a score is added.

---

## Question 2: Inheritance (Campus Shop Products)

### Output

```text
--- Summaries ---
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 18.50 - Expires: 2026-12-01
Wireless Headphones (EL-001) - GHS 350.00 - Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB

--- Expiry check (today is 2026-12-23) ---
Jasmine Rice expired? no
Fresh Milk expired? yes
Rice on its last day (2027-06-30) expired? no

--- Discount on the phone ---
Before: Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB
After 15% off: Galaxy A15 (SP-001) - GHS 2040.00 - Warranty: 24 months - Storage: 128GB
Short name: Galaxy A15 128GB

--- Is a SmartPhone a Product? ---
$phone instanceof SmartPhone: yes
$phone instanceof ElectronicItem: yes
$phone instanceof Product: yes
$phone instanceof FoodItem: no
get_parent_class($phone): ElectronicItem
get_parent_class(ElectronicItem): Product

--- Things that must fail ---
Discount of 150%: Discount must be between 0 and 100.
Expiry 31/12/2026: Expiry date must look like 2026-12-31 (Y-m-d).
Read $phone->name from outside: Cannot access protected property SmartPhone::$name
```

### Class hierarchy

```text
Product
|-- FoodItem
`-- ElectronicItem
    `-- SmartPhone
```

### Why SmartPhone can use `$this->name` but not `$this->sku`

In `Product`, `$name` is `protected` and `$sku` is `private`. A `protected` property can be used inside the class and inside any subclass, so `SmartPhone` can read `$this->name` in `getShortName()`. A `private` property belongs only to `Product`, so `SmartPhone` cannot see `$sku`. PHP does not look up the parent's private property; it treats `$this->sku` in the subclass as a new property that does not exist. I tried it in a temporary file:

```text
Warning: Undefined property: Phone::$sku
Fatal error: Uncaught TypeError: Phone::t(): Return value must be of type string, null returned
```

So a subclass has to call `getSku()` to get the SKU.

### Overriding `getSku()` in `FoodItem`

I tried this in a temporary file (not in the submitted code):

```php
class BadFood extends FoodItem {
    public function getSku(): string { return 'FAKE'; }
}
```

Error:

```text
Fatal error: Cannot override final method Product::getSku()
```

**Explanation:** I made `getSku()` `final` in `Product`, so no subclass can override it. The SKU identifies the product, so it should always come from that one version in `Product`. PHP stops the program before it runs.

**Note:** The question says `getSummary()` should also be `final`, but it also says `FoodItem`, `ElectronicItem` and `SmartPhone` must override it. Both cannot be true in PHP. I made `getSku()` and `getPrice()` `final` instead and left `getSummary()` open so the subclasses can override it.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output

```text
--- Checkout for GHS 200 ---
Amount: GHS 200.00 | Mobile Money (MTN, 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Card (**** 1234) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

--- Mobile money on every network (GHS 100) ---
Amount: GHS 100.00 | Mobile Money (MTN, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00
Amount: GHS 100.00 | Mobile Money (Telecel, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00
Amount: GHS 100.00 | Mobile Money (AirtelTigo, 0501234567) | Fee: GHS 1.00 | Total: GHS 101.00

--- Invalid mobile money numbers ---
Phone 12345: Phone number must be 10 digits starting with 0.
Phone 1234567890: Phone number must be 10 digits starting with 0.
Phone 02412345ab: Phone number must be 10 digits starting with 0.
Phone 024123456789: Phone number must be 10 digits starting with 0.

--- Invalid card number ---
Card 1234: Card number must be 13 to 19 digits.
```

### How `checkout()` gives a different result for each object

`checkout()` only knows the `PaymentMethod` interface. It calls `$method->getFee($amount)` and `$method->getName()`, and PHP runs the version belonging to the real object passed in. So `CardPayment` takes 2.5% and shows the last 4 digits, `CashPayment` gives 0, and `BankTransfer` gives 3.50. The code of `checkout()` stays the same. The objects bring the difference, so I need no `if`, `switch` or `instanceof`.

To support a gift voucher, I would only **add** a new class `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()`. I would **not change** `checkout()`, the `PaymentMethod` interface, or the four classes I already have.

---

## Question 4: Abstraction (Report Exporters)

### Output

```text
--- CSV ---
student_id,name,lab1,lab2,lab3
22454035,Yamamoto Genryusai,18,17.5,20
22454036,Shuinse Kuraku,15,12,16
22454037,"Kurosaki Ichigo",19,18,17.5
22454038,"Zaraki Kenpachi",11,14,13
4 records. Generated on 2026-12-23

--- Markdown ---
# DCIT 201 Lab Scores

 student_id | name | lab1 | lab2 | lab3 |
| --- | --- | --- | --- | --- |
| 22454035 | Yamamoto Genryusai | 18 | 17.5 | 20 |
| 22454036 | Shuinse Kuraku | 15 | 12 | 16 |
| 22454037 | "Kurosaki Ichigo"| 19 | 18 | 17.5 |
| 22454038 |"Zaraki Kenpachi" | 11 | 14 | 13 |

4 records. Generated on 2026-12-23

--- Saving the files ---
Saved: output/lab-scores.csv
Saved: output/lab-scores.md

--- Things that must fail ---
new ReportExporter(): Cannot instantiate abstract class ReportExporter
Export with no rows: There are no rows to export.
```

The saved files are in `q4-abstraction/output/`.

### Why `export()` is `final` but `formatHeader()` and `formatRow()` are abstract

`export()` is the same recipe for every report: header, then rows, then footer. I made it `final` so no subclass can change that order. `formatHeader()` and `formatRow()` are the parts that change between formats (commas for CSV, a `|` table for Markdown), so I made them `abstract`. Every subclass must write them, and `ReportExporter` cannot be created on its own.

### Interface vs abstract class vs trait

- **Interface (`Exportable`)** is only a promise of what an exporter can do (`export()` and `getFileExtension()`). It has no code. `saveReport()` only needs an `Exportable`, so it works with any exporter.
- **Abstract class (`ReportExporter`)** is a half-finished class. It holds the shared fields (title and date), the shared `export()` steps and the footer, and leaves the format-specific parts to `CsvExporter` and `MarkdownExporter`. I cannot create an object from it.
- **Trait (`Timestampable`)** is a piece of code (`stamp()`) that a class copies in with `use`. It is not inheritance, so any class can use it, even one that does not extend `ReportExporter`.

---

## Use of AI tools

I used Claude to help me understand some errors, check my work against the assignment requirements, and simplify some parts of the code and README. I ran the programs, read through the code and made sure I understood what it does before submitting it.
