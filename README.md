# DCIT 201 Assignment 2 - PHP

**Name:** Boansi Prince Agyei
**Student ID:** 22444954
**Repository:** https://github.com/King-Falcon/dcit201-assignment2-php-22444954

## Question 1: Encapsulation

### How to run
```
cd q1-encapsulation
php index.php
```

### Output
```
Student Academic Record
Student ID: 22333456
Student Name: Simora Boakye


Adding Scores
bool(true)

bool(true)

bool(true)


Testing Invalid Score
bool(false)


Testing Duplicate Course
bool(false)


Testing Invalid Course Code
bool(false)


Academic Summary
Total Courses: 3
Average Score: 76.33


Course Grades
DCIT 201: A
MATH 121: B+
DCIT 203: C+
DCIT 205: N/A

Testing Empty Name
Error: Student name cannot be empty.

Testing Private Property
Error: Cannot access private scores property.

Testing Readonly Student ID
Error: Cannot change readonly student ID.
```

### In your README
### Difference Between Private and Readonl

Private: A private property can only be accessed or modified from within the class where it is declared. It cannot be accessed directly from outside the class.

Readonly: A readonly property can be accessed from outside the class, but its value cannot be changed after it has been initialized.

### Why $studentId is Public and Readonly

The $studentId property is declared as public readonly because the student ID needs to be accessible from outside the class, but it must not be changed after the student record has been created. This ensures that every student keeps the same ID throughout the record's lifetime.
Why $scores Is Private
The $scores property is declared as private to protect students' academic scores from direct access or modification outside the class. Scores can only be added through the addScore() method, which validates the course code, checks that the score is between 0 and 100, and prevents duplicate courses.

## AI Use
I used AI to create a skeleton of the README for use through the assignment. I also got some errors and after countless research, AI was used to make it right.

## Question 2: Inheritance

### How to run
```
cd q2-inheritance
php index.php
```

### Output
```

Campus Shop Products

Product Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-10
Milo 500g (FD-002) - GHS 45.00 | Expiry Date: 2027-12-31
HP Wireless Mouse (EL-001) - GHS 150.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-001) - GHS 3500.00 | Warranty: 24 months | Storage: 256GB

Food Expiry Checks
Jasmine Rice expired: bool(true)

Milo expired: bool(false)

Applying Phone Discount
After 10% discount:
Samsung Galaxy A55 (SP-001) - GHS 3150.00 | Warranty: 24 months | Storage: 256GB

Inheritance Checks
Is SmartPhone an ElectronicItem? bool(true)

Is SmartPhone a Product? bool(true)

Immediate parent class of SmartPhone: ElectronicItem
Immediate parent class of ElectronicItem: Product
```

### In your README
<why SmartPhone can use $this->name but not $this->sku>

The $name property is declared as protected in the Product class. This means it can be accessed inside the Product class and its subclasses, including ElectronicItem and SmartPhone.

However, $sku is declared as private. Private properties can only be accessed directly within the class where they are declared. Therefore, SmartPhone cannot directly access $this->sku.

Error when overriding getSku():
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\paboansi\Desktop\dcit201-assignment2\q2-inheritance\FoodItem.php on line 34
Stack trace:
#0 {main}
```
<explain the error>
The error occurred because the getSku() method was declared as final in the Product class.
The final keyword prevents child classes from overriding a method inherited from a parent class.
Therefore, FoodItem cannot provide its own implementation of getSku(). This ensures that all subclasses use the original method defined in product

## AI use
I used AI to refine my code as I was getting errors when comipiling to see if it will run. Some of them where syntax errors of which AI helped made it clear what is and what is not supposed to be there

## Question 3: Polymorphism

### How to run
```
cd q3-polymorphism
php index.php
```

### Output
```
Checkout Payment Methods
Payment: MTN Mobile Money (0241234567) | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment: Card ending in 5678 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment: Cash | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Testing Invalid Mobile Money Number
Error: Phone number must be 10 digits starting with 0.
```

### In your README
<how checkout() gives different results, and what adding a gift voucher would need>
# Polymorphism – Checkout Payment Methods

### 1. How checkout() Demonstrates Polymorphism

The `checkout()` function demonstrates polymorphism because it can accept different payment objects through the same `PaymentMethod` interface.
Although MobileMoney, CardPayment, CashPayment and BankTransfer are different classes, they all implement the same methods: `getName()` and `getFee()`.
When checkout() calls these methods, each object provides its own implementation. For example, MobileMoney calculates a 1% fee, CardPayment calculates a 2.5% fee, CashPayment charges nothing, and BankTransfer charges a fixed GHS 3.50.
Therefore, the same checkout() function produces different results depending on the payment object passed to it, without changing its code.

### 2. Adding a New Payment Type (Gift Voucher)

To support a new payment type such as a gift voucher, I would create a new `GiftVoucher` class that implements the `PaymentMethod` interface.
The new class would provide its own implementations of `getName()` and `getFee()`.
I would only need to add a new GiftVoucher object to the payments array.
I would not need to modify the existing `checkout()` function or the other payment classes.
This demonstrates the flexibility and extensibility of polymorphism.

### AI use
I used AI to refine some of the codes and learn why some of them failed to cpmpile. I used it to check errors and help understand the work

## Question 4: Abstraction

### How to run
```
cd q4-abstraction
php index.php
```

### Output
```
CSV Report
Student ID,Name,DCIT 201,MATH 121
12345678,Simora Boakye,85,78
23456789,Bernard Maunger,90,82
34567890,Bismark Owusu,75,68
Total records: 3
Generated on 2026-12-29

Markdown Report
# Student Lab Scores

| Student ID | Name | DCIT 201 | MATH 121 |
| --- | --- | --- | --- |
| 12345678 | Simora Boakye | 85 | 78 |
| 23456789 | Bernard Maunger | 90 | 82 |
| 34567890 | Bismark Owusu | 75 | 68 |

Total records: 3
Generated on 2026-12-29

Saving Reports
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

Testing Abstract Class
Error: Cannot instantiate abstract class ReportExporter
```

### In your README
<why export() is final but formatHeader() and formatRow() are abstract; roles of the interface, abstract class and trait>

# Abstraction – Report Exporters

### 1. Why export() Is Final While formatHeader() and formatRow() Are Abstract

The `export()` method is declared as final to ensure that all report exporters follow the same exporting process. This process involves generating the header, processing each row and adding the footer. Making it final prevents subclasses from changing this process.

On the other hand, `formatHeader()` and `formatRow()` are declared as abstract because different exporters need different formatting methods. For example, CsvExporter separates values using commas, while MarkdownExporter uses pipes and hyphens to create a Markdown table.

Therefore, the abstract methods allow each subclass to provide its own formatting, while the final export() method maintains a consistent exporting procedure.

### 2. Difference Between the Interface, Abstract Class and Trait

The interface defines the methods that every exporter must implement. It ensures that all exporters have an export() method and a getFileExtension() method.

The abstract class provides shared properties and functionality for the different exporters. It contains the title, date, timestamp functionality, footer formatting and the common export process. It also declares abstract methods that subclasses must implement.

The trait provides reusable timestamp functionality through the stamp() method. It allows the same functionality to be used in different classes without requiring inheritance.

## AI use
I used claude to help make some ammends with the index.php since i had a  difficult time there. I got some few errors used claude to fix them. Some of which are syntax erros and others just things that are not supposed to be added at all
