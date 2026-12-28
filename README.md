# Jethro Adjei-Anim
## 22484154
### https://github.com/jAnaaK-1/dcit201-assignment2-php--22484154-.git


#### Q1 - Encapsulation

Difference between private and readonly

private controls who can access a property. Only code inside the class can read or change it, and the class can change it as often as it likes.

readonly controls whether a property can change. It can be set only once, from inside the class, and cannot be changed after that, even by the class itself. It does not hide the value: a public readonly property can be read from anywhere.

$studentId is public and readonly because The student ID is safe to read from outside the class, but it must never change once the record exists. public allows reading it directly, without a getter, and readonly stops it from being changed.

$scores is private because Scores must change, because new courses are added over time, so $scores cannot be readonly. It is private so that outside code cannot write to it directly. Every new score has to go through addScore(), which checks the course code, the score range and duplicates. Other classes read the data through getScore(), getCourseCount(), getAverage() and getGrade().


Code Output:
ID: 10912345
Name: Ama Mensah
Average with no scores: 0

Adding scores
DCIT 201 (85): added
DCIT 203 (72.5): added
MATH 223 (49): added
dcit 205 (60): rejected
DCIT205 (60): rejected
DCIT 207 (101): rejected
DCIT 209 (-1): rejected
DCIT 201 (90): rejected

Results
DCIT 201: score 85, grade A
DCIT 203: score 72.5, grade B
MATH 223: score 49, grade E
STAT 221: score -, grade N/A
Course count: 3
Average: 68.83

Invalid input
Bad ID: Student ID must be exactly 8 digits.
Bad name: Name cannot be empty.
Changing ID: Cannot modify readonly property StudentRecord::$studentId
Reading scores: Cannot access private property StudentRecord::$scores


##### Q2 - Inheritance
# Question 2: Inheritance (Campus Shop Products)

$name is protected in Product, so it can be used inside Product and in
every class that inherits from it. SmartPhone extends ElectronicItem, which
extends Product, so SmartPhone can use $this->name.

`$sku` is `private`, so only code written inside `Product` can use it. Subclasses
cannot access it directly. To get the SKU, `SmartPhone` calls the inherited
public method `$this->getSku()`.

## Trying to override `getSku()` in `FoodItem`

I added this method to `FoodItem`:

```php
public function getSku(): string
{
    return "FOOD";
}
```

Running `php index.php` gave this error:

    PHP Fatal error:  Cannot override final method Product::getSku() in .../FoodItem.php on line 29

`getSku()` is declared `final` in `Product`, which means no subclass is allowed
to replace it. This guarantees that every product returns its SKU in the same
way. PHP rejects the class before the program can use it, so none of the output
is printed. I removed the method afterwards so that the program runs again.

Code Output:

Summaries
Jasmine Rice 5kg (FD-001) - GHS 120.00, Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00, Warranty: 12 months
Galaxy A15 (SP-001) - GHS 2,000.00, Warranty: 24 months, Storage: 128 GB

Expiry check on 2026-12-28
Rice: not expired
Milk: expired

Phone after a 10% discount
Galaxy A15 (SP-001) - GHS 1,800.00, Warranty: 24 months, Storage: 128 GB

Is a SmartPhone a Product?
instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product