<?php
declare(strict_types=1);
abstract class Employee {
    public function __construct(protected string $name, protected float $baseSalary) {}
    abstract public function calculateSalary(): float;
    public function getName(): string { return $this->name; }
}
class Manager extends Employee {
    public function calculateSalary(): float { return $this->baseSalary * 1.2; }
}
class Developer extends Employee {
    private int $overtimeHours = 0;
    public function setOvertimeHours(int $hours): void { $this->overtimeHours = $hours; }
    public function calculateSalary(): float { return $this->baseSalary + $this->overtimeHours * 500; }
}
class Intern extends Employee {
    public function calculateSalary(): float { return $this->baseSalary * 0.5; }
}
function printPayroll(array $employees): void {
    $total = 0;
    echo "Имя — Зарплата\n";
    foreach ($employees as $employee) {
        $salary = $employee->calculateSalary();
        echo $employee->getName(), ' — ', $salary, " руб.\n";
        $total += $salary;
    }
    echo "Общий фонд: $total руб.\n";
}
// Employee нельзя создать напрямую: это абстрактный класс с нереализованным методом.
$developer = new Developer('Иван', 60000);
$developer->setOvertimeHours(10);
printPayroll([new Manager('Анна', 50000), $developer, new Intern('Олег', 30000)]);
