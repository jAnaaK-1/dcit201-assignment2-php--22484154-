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

