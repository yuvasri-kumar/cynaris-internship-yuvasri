
<?php
// PHP Fundamentals - Week 3 Day 1

// 1. Variables
$name = "Yuvasri";
$age = 20;
$course = "Full Stack Development";

echo "<h1>PHP Fundamentals</h1>";

echo "<h2>1. Variables</h2>";
echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Course: " . $course . "<br>";

// 2. Arrays
echo "<h2>2. Arrays</h2>";

$subjects = ["HTML", "CSS", "JavaScript", "PHP"];

foreach ($subjects as $subject) {
    echo $subject . "<br>";
}

// 3. Loops
echo "<h2>3. Loops</h2>";

for ($i = 1; $i <= 5; $i++) {
    echo "Number: " . $i . "<br>";
}

// 4. Conditional Statements
echo "<h2>4. Conditional Statements</h2>";

$mark = 85;

if ($mark >= 90) {
    echo "Grade: A";
} elseif ($mark >= 75) {
    echo "Grade: B";
} elseif ($mark >= 50) {
    echo "Grade: C";
} else {
    echo "Grade: Fail";
}
?>
