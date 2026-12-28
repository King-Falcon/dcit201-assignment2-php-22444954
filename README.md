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

## Question 2: Inheritance

### How to run
```
cd q2-inheritance
php index.php
```

### Output
```
<paste output>
```

### In your README
<why SmartPhone can use $this->name but not $this->sku>

Error when overriding getSku():
```
<paste error>
```
<explain the error>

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