# dcit201-assignment2-php-22485015

DCIT 201 Assignment2 - php

Name: Zelda Dzifa Sefordzi

Student ID: 22485015

Repository link: https://github.com/Zee-Dzi/dcit201-assignment2-php-22485015.git


Running each question
To run a question, open the terminal first.

For question 1,
1. Type "cd q1-encapsulation" in the terminal.
2. Then, type "php index.php" and press enter.

For question 2,
1. Type "cd q2-inheritance" in the terminal.
2. Then, type "php index.php" and press enter.

For question 3,
1. Type "cd q3-polymorphism" in the terminal.
2. Then, type "php index.php" and press enter.

For question 4,
1. Type "cd q4-abstraction" in the terminal.
2. Then, type "php index.php" and press enter.


Question 1 output

```
Student: John Mensah (22425510)
Average with no scores: 0
DCIT 201 (85): added
STAT 221 (70): added
MATH 223 (65): added
DCIT 203 (105): rejected
DCIT 201 (50): rejected
dcit201 (60): rejected
Courses: 3
Average: 73.33
DCIT 201 grade: A
STAT 221 grade: B
MATH 223 grade: C+
CBAS 210 grade: N/A
Caught: Student ID must be exactly 8 digits.
Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId

```

Question 2 output

```
Milo Tin (FD-001) - GHS 120.00, expires 2027-06-30
Nido Tin (FD-002) - GHS 25.00, expires 2026-12-01
Hot Plate (EL-001) - GHS 180.00, 12 months warranty
Galaxy A04 (SP-001) - GHS 2,000.00, 24 months warranty, 128GB storage
FD-001: not expired
FD-002: expired
After 10% discount: Galaxy A04 (SP-001) - GHS 1,800.00, 24 months warranty, 128GB storage
Caught: Discount must be from 0 to 100.
bool(true)
ElectronicItem
Product
```

Question 3 output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

Question 4 output

```
Student ID,Name,Score
11111111,Ama,85
22222222,Kofi,72
33333333,Esi,64
Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 11111111 | Ama | 85 |
| 22222222 | Kofi | 72 |
| 33333333 | Esi | 64 |

Records: 3. Generated on 2026-12-28

Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```


Question 1
'private' ensures that code within a class cannot be read or modified outside the class whilst 'readonly' ensures that changes cannot be made to the code at all.

$studentID is public and readonly because it should not be changed after it is set but it can be viewed by other classes.
$scores is private because all the scores have to go through addScore() to avoid duplicates or wrong scores.

Question 2
SmartPhone can use $this->name but not $this->sku because an object in SmartPhone can only read the code in $name since it is public and $sku is private.

```
 PHP Fatal error:  Cannot override final method Product::getSku() in C:\Users\zsdzi\OneDrive\Desktop\DCIT\DCIT 201\dcit201-assignment2-php-22485015\dcit201-assignment2-php-22485015\q2-inheritance\FoodItem.php on line 31
Stack trace:
#0 C:\Users\zsdzi\OneDrive\Desktop\DCIT\DCIT 201\dcit201-assignment2-php-22485015\dcit201-assignment2-php-22485015\q2-inheritance\index.php(8): require_once()
#1 {main}

Fatal error: Cannot override final method Product::getSku() in C:\Users\zsdzi\OneDrive\Desktop\DCIT\DCIT 201\dcit201-assignment2-php-22485015\dcit201-assignment2-php-22485015\q2-inheritance\FoodItem.php on line 31
Stack trace:
#0 C:\Users\zsdzi\OneDrive\Desktop\DCIT\DCIT 201\dcit201-assignment2-php-22485015\dcit201-assignment2-php-22485015\q2-inheritance\index.php(8): require_once()
#1 {main}
```
getSku() is final which means it cannot be overridden by a subclass.

Question 3
export() is final so that all reports follow one order.
formatHeader() and formatRow() are abstract because each format must supply its own version. The interface states what any exporter can do, the abstract class holds the shared state and steps, and the trait provides a reusable stamp() method that any class could use.

Question 4


I used an AI tool to learn about and correct the errors I obtained when compiling my codes. I also used it to learn about creating multiple classes in one file.