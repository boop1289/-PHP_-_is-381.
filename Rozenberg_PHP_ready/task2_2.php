<?php
declare(strict_types=1);
// Розенберг Денис, ИС-381
interface ValidatorInterface {
    public function validate(mixed $value): bool;
    public function getErrorMessage(): string;
}
interface NamedInterface { public function getName(): string; }
class MinLengthValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function __construct(private int $minLength) {}
    public function getName(): string { return 'Минимальная длина'; }
    public function getErrorMessage(): string { return $this->error; }
    public function validate(mixed $value): bool {
        $valid = is_string($value) && preg_match_all('/./us', $value) >= $this->minLength;
        $this->error = $valid ? '' : 'Слишком короткая строка или неверный тип';
        return $valid;
    }
}
class RangeValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function __construct(private float $min, private float $max) {}
    public function getName(): string { return 'Диапазон'; }
    public function getErrorMessage(): string { return $this->error; }
    public function validate(mixed $value): bool {
        $valid = (is_int($value) || is_float($value)) && $value >= $this->min && $value <= $this->max;
        $this->error = $valid ? '' : 'Число вне допустимого диапазона или неверный тип';
        return $valid;
    }
}
class EmailValidator implements ValidatorInterface, NamedInterface {
    private string $error = '';
    public function getName(): string { return 'Email'; }
    public function getErrorMessage(): string { return $this->error; }
    public function validate(mixed $value): bool {
        $valid = is_string($value) && filter_var($value, FILTER_VALIDATE_EMAIL) !== false;
        $this->error = $valid ? '' : 'Неверный адрес почты';
        return $valid;
    }
}
function runValidation(array $validators, mixed $value): bool {
    $result = true;
    foreach ($validators as $validator) {
        $valid = $validator->validate($value);
        echo $validator->getName() . ': ' . ($valid ? 'успешно' : $validator->getErrorMessage()) . PHP_EOL;
        if (!$valid) $result = false;
    }
    return $result;
}
$login = [new MinLengthValidator(5)];
$age = [new RangeValidator(18, 99)];
$email = [new EmailValidator()];
runValidation($login, 'denis');
runValidation($login, 'abc');
runValidation($age, 18);
runValidation($age, 15);
runValidation($email, 'user@mail.com');
runValidation($email, 'user');
