<?php

if(isset($_GET['action']) && $_GET['action'] == "json") {

    $student = array(
        "name" => "Khalid",
        "id" => 123,
        "marks" => 95
    );

    echo json_encode($student);
    exit();
}

if(isset($_GET['num'])) {
    $num = $_GET['num'];
    echo "Your number: " . $num;
    exit();
}

if(isset($_POST['student']) && isset($_POST['feedback'])) {

    $student = $_POST['student'];
    $feedback = $_POST['feedback'];

    echo "Thank you for your feedback ";
    exit();
}

echo "This is a server side text ";

?>
