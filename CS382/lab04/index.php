<?php

abstract class Employee {
    protected $name;
    protected $employeeId;
    protected $baseSalary;

    public function __construct($name, $employeeId, $baseSalary) {
        $this->name = $name;
        $this->employeeId = $employeeId;
        $this->baseSalary = $baseSalary;
    }

    public function getName() {
        return $this->name;
    }

    public function getEmployeeId() {
        return $this->employeeId;
    }

    public function getBaseSalary() {
        return $this->baseSalary;
    }

    abstract public function calculateSalary();
}

class FullTimeEmployee extends Employee {
    private $bonus;

    public function __construct($name, $employeeId, $baseSalary, $bonus) {
        parent::__construct($name, $employeeId, $baseSalary);
        $this->bonus = $bonus;
    }

    public function calculateSalary() {
        return $this->baseSalary + $this->bonus;
    }
}

class PartTimeEmployee extends Employee {
    private $hoursWorked;
    private $hourlyRate;

    public function __construct($name, $employeeId, $baseSalary, $hoursWorked, $hourlyRate) {
        parent::__construct($name, $employeeId, $baseSalary);
        $this->hoursWorked = $hoursWorked;
        $this->hourlyRate = $hourlyRate;
    }

    public function calculateSalary() {
        return $this->hoursWorked * $this->hourlyRate;
    }
}

class ContractEmployee extends Employee {
    private $contractAmount;

    public function __construct($name, $employeeId, $baseSalary, $contractAmount) {
        parent::__construct($name, $employeeId, $baseSalary);
        $this->contractAmount = $contractAmount;
    }

    public function calculateSalary() {
        return $this->contractAmount;
    }
}

$data = [
    ["type"=>"FullTimeEmployee","employeeId"=>"E001","name"=>"Ahmed Hassan","baseSalary"=>5000,"bonus"=>800],
    ["type"=>"PartTimeEmployee","employeeId"=>"E002","name"=>"Sara Ali","baseSalary"=>0,"hoursWorked"=>120,"hourlyRate"=>25],
    ["type"=>"ContractEmployee","employeeId"=>"E003","name"=>"Omar Khalid","baseSalary"=>0,"contractAmount"=>7000],
    ["type"=>"FullTimeEmployee","employeeId"=>"E004","name"=>"Fatima Noor","baseSalary"=>6200,"bonus"=>1000],
    ["type"=>"PartTimeEmployee","employeeId"=>"E005","name"=>"Yousef Ibrahim","baseSalary"=>0,"hoursWorked"=>95,"hourlyRate"=>30],
    ["type"=>"ContractEmployee","employeeId"=>"E006","name"=>"Mona Saeed","baseSalary"=>0,"contractAmount"=>8500],
    ["type"=>"FullTimeEmployee","employeeId"=>"E007","name"=>"Khalid Rahman","baseSalary"=>7200,"bonus"=>1500],
    ["type"=>"PartTimeEmployee","employeeId"=>"E008","name"=>"Noura Ahmed","baseSalary"=>0,"hoursWorked"=>110,"hourlyRate"=>28],
    ["type"=>"ContractEmployee","employeeId"=>"E009","name"=>"Tariq Mahmoud","baseSalary"=>0,"contractAmount"=>6000],
    ["type"=>"FullTimeEmployee","employeeId"=>"E010","name"=>"Lina Abdullah","baseSalary"=>5800,"bonus"=>900]
];

$employees = [];

foreach ($data as $emp) {
    if ($emp["type"] == "FullTimeEmployee") {
        $employees[] = new FullTimeEmployee($emp["name"], $emp["employeeId"], $emp["baseSalary"], $emp["bonus"]);
    } elseif ($emp["type"] == "PartTimeEmployee") {
        $employees[] = new PartTimeEmployee($emp["name"], $emp["employeeId"], $emp["baseSalary"], $emp["hoursWorked"], $emp["hourlyRate"]);
    } elseif ($emp["type"] == "ContractEmployee") {
        $employees[] = new ContractEmployee($emp["name"], $emp["employeeId"], $emp["baseSalary"], $emp["contractAmount"]);
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Payroll System</title>
    <style>
        table { border-collapse: collapse; width: 70%; margin: 20px auto; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        th { background-color: #ddd; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Payroll Management System</h2>

<table>
    <tr>
        <th>Employee ID</th>
        <th>Name</th>
        <th>Base Salary</th>
        <th>Total Salary</th>
    </tr>

    <?php foreach ($employees as $e): ?>
    <tr>
        <td><?= $e->getEmployeeId(); ?></td>
        <td><?= $e->getName(); ?></td>
        <td><?= $e->getBaseSalary(); ?></td>
        <td><?= $e->calculateSalary(); ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>
