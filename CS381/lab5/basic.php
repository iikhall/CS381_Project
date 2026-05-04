<?php

$name = "Ahmed";
$age = 25;
$gpa = 3.75;
$isStudent = true;
$courses = null;

echo "<h2>Variable Values</h2>";
echo "<p>Name: $name</p>";
echo "<p>Age: $age</p>";
echo "<p>GPA: $gpa</p>";
echo "<p>Is Student: " . ($isStudent ? 'true' : 'false') . "</p>";
echo "<p>Courses: $courses</p>";

echo "<h2>Type Information</h2>";
echo "<pre>";
var_dump($name);
var_dump($age);
var_dump($gpa);
var_dump($isStudent);
var_dump($courses);
echo "</pre>";

$firstName = "Ahmed";
$lastName = "Ali";
$fullName = $firstName . " " . $lastName;

echo "<h2>String Operations</h2>";
echo "<p>Full Name: $fullName</p>";
echo "<p>Length: " . strlen($fullName) . "</p>";
echo "<p>Uppercase: " . strtoupper($fullName) . "</p>";

$a = 10;
$b = 3;

echo "<h2>Arithmetic Operations</h2>";
echo "<p>$a + $b = " . ($a + $b) . "</p>";
echo "<p>$a - $b = " . ($a - $b) . "</p>";
echo "<p>$a * $b = " . ($a * $b) . "</p>";
echo "<p>$a / $b = " . ($a / $b) . "</p>";
echo "<p>$a % $b = " . ($a % $b) . "</p>";
echo "<p>$a ** $b = " . ($a ** $b) . "</p>";

$x = 5;
$y = "5";

echo "<h2>Comparison Operators</h2>";
echo "<p>5 == '5': " . ($x == $y ? 'true' : 'false') . "</p>";
echo "<p>5 === '5': " . ($x === $y ? 'true' : 'false') . "</p>";

?>
