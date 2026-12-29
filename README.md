# DCIT 201 Assignment 2
## Object-Oriented Programming Principles in PHP

**Name:** Acheampong Desiree Kurang  
**Student ID:** 22481047  
**Course:** DCIT 201 - Programming I  
**Academic Year:** 2026/2027  

**GitHub Repository:**  
https://github.com/des-i-ray/dcit201-assignment2-php-22481047

---

## Project Overview

This assignment demonstrates the four major Object-Oriented Programming (OOP) principles in PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is stored in its own folder and includes an `index.php` file for testing.

## How to Run the Programs

PHP 8.3 or a compatible PHP 8 version is required.

From the project directory, run each question separately:

**Question 1 – Encapsulation**
```bash
cd q1-encapsulation
php index.php
```

**Question 2 – Inheritance**
```bash
cd q2-inheritance
php index.php
```

**Question 3 – Polymorphism**
```bash
cd q3-polymorphism
php index.php
```

**Question 4 – Abstraction**
```bash
cd q4-abstraction
php index.php
```

Return to the project root before running another question:

```bash
cd ..
```

---

## Question 1 – Encapsulation

Encapsulation is the OOP principle of protecting an object's data by controlling how it can be accessed or modified.

In this question, the `StudentRecord` class uses private properties to protect student information and scores. Public methods provide controlled access to the data.

The student ID is declared as `public readonly` because it should be accessible but must not be changed after initialization. Scores are private so they can only be accessed or modified through the class's methods.

The tests demonstrate valid operations and reject invalid student details and scores.

## Question 2 – Inheritance

Inheritance allows a class to acquire properties and methods from another class using the `extends` keyword.

The `Product` class serves as the parent class. `FoodItem` and `ElectronicItem` inherit from it, while `SmartPhone` inherits from `ElectronicItem`.

`SmartPhone` can access the protected `$name` property through inheritance, but it cannot directly access the private `$sku` property.

The `final` keyword prevents the `getSku()` method from being overridden by child classes.

The tests demonstrate inheritance, method overriding, validation, and the class hierarchy.

## Question 3 – Polymorphism

Polymorphism allows different classes to respond to the same method call in their own ways.

The `PaymentMethod` interface defines a common structure for the payment classes. `MobileMoney`, `CardPayment`, `CashPayment`, and `BankTransfer` implement the interface.

The `checkout()` function accepts different payment objects through the same interface and calculates their respective fees.

A new payment type, `GiftVoucher`, can be added by implementing the interface without changing the existing `checkout()` function. This demonstrates extensibility and polymorphism.

## Question 4 – Abstraction

Abstraction hides implementation details and exposes only the essential features needed by other parts of a program.

The `Exportable` interface defines the methods that an exporter must provide. The abstract `ReportExporter` class provides shared functionality and requires concrete exporters to provide their formatting behaviour.

`CsvExporter` and `MarkdownExporter` extend `ReportExporter` to produce different report formats.

The `Timestampable` trait provides reusable timestamp functionality.

The `export()` method is declared `final` so child classes cannot override the main export process. Abstract methods allow each exporter to implement its own formatting.

The `saveReport()` function accepts any object implementing `Exportable`, demonstrating programming to an interface.

The tests demonstrate CSV and Markdown generation, file saving, abstract-class restrictions, empty-data validation, and the final method restriction.

---

## Program Outputs

The following are the terminal outputs produced by running each question's `index.php` file.

### Question 1 – Encapsulation

```text
Record for: Ama Mensah (ID 10987654)

Adding scores
addScore("DCIT 201", 85)                         -> true (accepted)
addScore("DCIT 205", 72.5)                       -> true (accepted)
addScore("MATH 223", 58)                         -> true (accepted)
addScore("UGRC 210", 40)                         -> true (accepted)
addScore("DCIT 207", 79.5)                       -> true (accepted)

Rejected
addScore("DCIT 301", 101)  above 100             -> false (rejected)
addScore("DCIT 301", -1)   below 0               -> false (rejected)
addScore("DCIT 201", 90)   duplicate             -> false (rejected)
addScore("dcit 301", 70)   bad format            -> false (rejected)
addScore("DCIT301", 70)    bad format            -> false (rejected)

Average and grades
Courses                                          -> 5
Average                                          -> 67.00
getGrade("DCIT 201") [85]                        -> A
getGrade("DCIT 207") [79.5]                      -> B+
getGrade("DCIT 205") [72.5]                      -> B
getGrade("MATH 223") [58]                        -> D+
getGrade("UGRC 210") [40]                        -> F
getGrade("CSEN 999")                             -> N/A
Average of an empty record                       -> 0.00

try/catch checks
Empty name rejected: Name must not be empty.
Name after setName with spaces: "Ama A. Mensah"
Bad student ID rejected: Student ID must be exactly 8 digits.
Reading $scores from outside failed: Cannot access private property StudentRecord::$scores
Writing $scores from outside failed: Cannot access private property StudentRecord::$scores
Changing $studentId failed: Cannot modify readonly property StudentRecord::$studentId
studentId is still 10987654
```

### Question 2 – Inheritance

```text
Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 15.50 - Expires: 2026-12-01
USB-C Charger 20W (EL-001) - GHS 85.00 - Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB

Expiry check (today is 2026-12-29)
FD-001 expired? no
FD-002 expired? yes

Discount on the phone
Before: Galaxy A15 (SP-001) - GHS 2400.00 - Warranty: 24 months - Storage: 128GB
After 10% off: Galaxy A15 (SP-001) - GHS 2160.00 - Warranty: 24 months - Storage: 128GB
applyDiscount is declared in: Product
Short label (uses $this->name): Galaxy A15 128GB

Is a SmartPhone a Product?
$phone instanceof SmartPhone:     yes
$phone instanceof ElectronicItem: yes
$phone instanceof Product:        yes
$phone instanceof FoodItem:       no
get_parent_class($phone):          ElectronicItem
get_parent_class(ElectronicItem):  Product
Chain: SmartPhone -> ElectronicItem -> Product
```

### Question 3 – Polymorphism

```text
=== checkout() for GHS 200.00 ===
Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card (**** 1234) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

=== Invalid mobile money numbers ===
"12345" rejected: Phone number must be 10 digits starting with 0.
"1241234567" rejected: Phone number must be 10 digits starting with 0.
"024123456a" rejected: Phone number must be 10 digits starting with 0.

=== Bonus: a new type, with checkout() unchanged ===
Amount: GHS 200.00 | Method: Gift Voucher | Fee: GHS 0.00 | Total: GHS 200.00
```

### Question 4 – Abstraction

```text
=== CsvExporter (.csv) ===
student_id,name,lab1,lab2,total
10987654,Ama Mensah,18.5,17,35.5
10987655,"Boateng, Kofi",15,19.5,34.5
10987656,"Efua ""Fifi"" Quaye",20,18,38
Records: 3 | Generated on 2026-12-29

Saved: output/lab_scores.csv (180 bytes)

=== MarkdownExporter (.md) ===
# DCIT 201 Lab Scores

| student_id | name | lab1 | lab2 | total |
| --- | --- | --- | --- | --- |
| 10987654 | Ama Mensah | 18.5 | 17 | 35.5 |
| 10987655 | Boateng, Kofi | 15 | 19.5 | 34.5 |
| 10987656 | Efua "Fifi" Quaye | 20 | 18 | 38 |

_Records: 3 | Generated on 2026-12-29_

Saved: output/lab_scores.md (280 bytes)

=== try/catch checks ===
new ReportExporter failed: Cannot instantiate abstract class ReportExporter
Empty export rejected: There are no rows to export.
Bad file name rejected: Base name may only contain letters, digits, _ and -.
export() is final: yes
```

**Generated output files:**
- `q4-abstraction/output/lab_scores.csv`
- `q4-abstraction/output/lab_scores.md`

---


## Use of AI

AI was used only for explanations of programming concepts and assistance with understanding and troubleshooting errors. The assignment code was written by me.

---