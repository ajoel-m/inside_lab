<?php
declare(strict_types=1);

final class RegistroValidation
{

    public static function registroValidarFecha(mixed $fecha): ?DateTimeImmutable
    {
        if (!is_string($fecha)) {
            throw new InvalidArgumentException('El formato de fecha es inválido');
        }
        if ($fecha === '') {
            return null;
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/D', $fecha)) {
            throw new InvalidArgumentException('El formato de fecha es inválido');
        }
        $zone = new DateTimeZone(getenv('APP_TIMEZONE') ?: 'UTC');
        $date = DateTimeImmutable::createFromFormat('!Y-m-d', $fecha, $zone);
        $errors = DateTimeImmutable::getLastErrors();
        if ($date === false || ($errors !== false
            && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            || $date->format('Y-m-d') !== $fecha) {
            throw new InvalidArgumentException('El formato de fecha es inválido');
        }
        return $date->modify('+1 day')->setTimezone(new DateTimeZone('UTC'));
    }
}
