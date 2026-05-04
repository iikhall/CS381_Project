<?php

$student_id = $_POST['student_id'];
$name = $_POST['name'];
$email = $_POST['email'];
$time = $_POST['time'];
$day = $_POST['day'];

echo "<h2>Registration Details</h2>";
echo "Student ID: $student_id <br>";
echo "Full Name: $name <br>";
echo "Email: $email <br>";
echo "Day: $day <br>";
echo "Time: $time <br><br>";

if ($time >= 7 && $time < 12) {
    echo "You have chosen a Morning Slot. The Morning shift is from 7 to 12 PM.";
} 
else if ($time >= 12 && $time <= 18) {
    echo "You have chosen an Evening Slot. The Evening shift is from 12 to 6 PM.";
} 
else {
    echo "Invalid time selected.";
}

?>
