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
<paste output>
```

### In your README
<how checkout() gives different results, and what adding a gift voucher would need>

## Question 4: Abstraction

### How to run
```
cd q4-abstraction
php index.php
```

### Output
```
<paste output>
```

### In your README
<why export() is final but formatHeader() and formatRow() are abstract; roles of the interface, abstract class and trait>

## AI use
<which AI tool you used and how>