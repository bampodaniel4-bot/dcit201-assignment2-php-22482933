# DCIT201 Assignment 2 – Object-Oriented Programming in PHP

## Student Information

- **Full Name:** Daniel Ohene Bampo
- **Student ID:** 22482933
- **Course:** DCIT201 – Programming I
- **Programming Language:** PHP 8.6

## GitHub Repository

Repository: `dcit201-assignment2-php-22482933`

Repository Link: [Insert your public GitHub repository link here]

## Project Structure

```text
dcit201-assignment2-php-22482933/
│
├── q1-encapsulation/
│   └── index.php
│
├── q2-inheritance/
│   └── index.php
│
├── q3-polymorphism/
│   └── index.php
│
├── q4-abstraction/
│   ├── index.php
│   └── output/
│       ├── student_scores.csv
│       └── student_scores.md
│
└── README.md
```

## Requirements

- PHP 8.6 or a compatible PHP 8 version.
- PHP CLI installed and configured.
- Visual Studio Code or another code editor.

## How to Run the Programs

Open the project folder in Visual Studio Code and open the terminal.

Run each question using the following commands:

### Question 1 – Encapsulation

```powershell
cd q1-encapsulation
php index.php
```

### Question 2 – Inheritance

```powershell
cd ../q2-inheritance
php index.php
```

### Question 3 – Polymorphism

```powershell
cd ../q3-polymorphism
php index.php
```

### Question 4 – Abstraction

```powershell
cd ../q4-abstraction
php index.php
```

## Question 1: Encapsulation – Student Academic Record

The StudentRecord class manages student academic information.

It validates student IDs, protects student scores, accepts valid course scores, calculates averages and assigns grades.

### Test Output

```text
STUDENT ACADEMIC RECORD
Student ID: 22482933
Student Name: Daniel Ohene Bampo

Adding scores:
bool(true)
bool(true)
bool(true)

Testing invalid entries:
bool(false)
bool(false)
bool(false)

Academic Results:
Course Count: 3
Average: 76.33
DCIT 201 Grade: A
DCIT 202 Grade: B+
DCIT 203 Grade: C+
Missing Course Grade: N/A

Testing empty name:
Error: Name cannot be empty.

Testing private property:
Error: Cannot access private scores property.

Testing readonly student ID:
Error: Student ID cannot be changed.
```

### Explanation: Private vs Readonly

A private property can only be accessed directly from within the class where it is declared. This protects sensitive information from being changed or accessed outside the class.

A readonly property can be initialized once and cannot be reassigned afterwards.

The student ID is public readonly because it needs to be accessible but should not be changed after initialization. The scores property is private because score information should be protected and controlled through class methods.

## Question 2: Inheritance – Campus Shop Products

This question demonstrates inheritance using Product, FoodItem, ElectronicItem and SmartPhone classes.

FoodItem and ElectronicItem inherit from Product, while SmartPhone inherits from ElectronicItem.

The program also demonstrates product discounts, expiry checking and product summaries.

### Test Output

```text
CAMPUS SHOP PRODUCTS

Food Items:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry: 2026-10-15
Milk Powder (FD-002) - GHS 85.00 | Expiry: 2027-12-20

Expiry Checks:
Rice expired? Yes
Milk expired? No

Electronic Items:
Laptop (EL-001) - GHS 6500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 4200.00 | Warranty: 12 months | Storage: 256GB

Applying 10% discount to smartphone:
Samsung Galaxy (SP-001) - GHS 3780.00 | Warranty: 12 months | Storage: 256GB

Inheritance Checks:
SmartPhone is an ElectronicItem: Yes
SmartPhone is a Product: Yes
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product
```

### Explanation: Inheritance and Final Methods

SmartPhone can access the protected name property because protected properties are accessible within the class and its subclasses.

SmartPhone cannot directly access the private sku property because private properties are only accessible within the class where they are declared.

A final method cannot be overridden by a child class. If FoodItem attempts to override the final getSku() method, PHP produces an error because the method is protected from being overridden.

The getSku() and getPrice() methods are final, while getSummary() is not final because the subclasses need to extend its functionality.

## Question 3: Polymorphism – Checkout Payment Methods

This question demonstrates polymorphism using a PaymentMethod interface.

The payment classes are MobileMoney, CardPayment, CashPayment and BankTransfer.

Each class implements the same interface but calculates its payment fees differently.

### Test Output

```text
CHECKOUT PAYMENT METHODS

Payment Results:
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 5678 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Ghana Commercial Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Payment Fees: GHS 10.50

Testing Invalid Mobile Money Number:
Error: Phone number must contain 10 digits starting with 0.
```

### Explanation: Polymorphism

Polymorphism allows different classes to implement the same interface while providing their own behaviour.

The checkout function accepts any object implementing PaymentMethod. It does not need to know the specific payment class.

A gift voucher can be added by creating a new class that implements PaymentMethod and provides its own getName() and getFee() methods. The existing checkout function does not need to change.

## Question 4: Abstraction – Report Exporters

This question demonstrates abstraction using an Exportable interface, Timestampable trait and ReportExporter abstract class.

CsvExporter generates CSV reports, while MarkdownExporter generates Markdown reports.

The program also saves the generated reports inside the output folder.

### Test Output

```text
REPORT EXPORTERS

CSV REPORT:
Student ID,Name,Course,Score
"22482933","Daniel Ohene Bampo","DCIT 201","85"
"22482934","Ama Mensah","DCIT 202","76"
"22482935","Kojo Asante","DCIT 203","68"
Total records: 3
Generated on 2026-12-28

MARKDOWN REPORT:
# Student Scores Report

| Student ID | Name | Course | Score |
| --- | --- | --- | --- |
| 22482933 | Daniel Ohene Bampo | DCIT 201 | 85 |
| 22482934 | Ama Mensah | DCIT 202 | 76 |
| 22482935 | Kojo Asante | DCIT 203 | 68 |
Total records: 3
Generated on 2026-12-28

SAVING REPORTS:
CSV saved to: output/student_scores.csv
Markdown saved to: output/student_scores.md

TESTING ABSTRACT CLASS:
Error: Cannot instantiate an abstract class.
```

### Explanation: Interface vs Abstract Class vs Trait

An interface defines methods that implementing classes must provide. It describes what a class should do.

An abstract class can contain both implemented methods and abstract methods. It provides a common foundation for related classes.

A trait allows reusable methods to be shared between different classes without requiring inheritance.

### Final Methods and Abstract Methods

A final method cannot be overridden by subclasses.

An abstract method declares a method that must be implemented by a child class.

An abstract class cannot be instantiated directly. It must be extended by another class that implements its abstract methods.

## AI Usage Statement

I used ChatGPT as an assistance tool to help generate and understand PHP code, explain object-oriented programming concepts, and troubleshoot programming errors during the development of this assignment. I tested the programs using PHP CLI.

## Conclusion

This assignment demonstrates the four major principles of object-oriented programming: encapsulation, inheritance, polymorphism and abstraction.

All four programs were executed successfully using PHP CLI, and the report files were generated successfully in Question 4.