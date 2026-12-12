<?php
declare(strict_types=1);

final class RegistroValidation{
    public static function registroValidarFecha(mixed $fecha):?DateTimeImmutable{
        $format = 'Y-m-d H:i:s';
        $dt = DateTimeImmutable::createFromFormat($format, $fecha);
        if($dt === false){
            throw new InvalidArgumentException('El formato de la fecha es inválido');
        }
        $errors = DateTimeImmutable::getLastErrors();
        if($errors !== false && ($errors['warning_count'] >0 || $errors['errors_count'] >0)){
            throw new InvalidArgumentException('El formato de la fecha es inválido');
        }
        if($dt->format($format) !==$fecha){
            throw new InvalidArgumentException('El formato de la fecha es inválido');
        }

        return $dt;
    }
}