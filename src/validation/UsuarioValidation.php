<?php

declare(strict_types=1);

final class UsuarioValidation{
    public function __construct(){}

    // validar 
    public static function validarUsuarioId(mixed $id):int{
        if(is_int($id)){
            $candidato = $id;
        } else if(is_string($id)){
            $candidato = trim($id);
        } else{
            throw new InvalidArgumentException("El identificador de usuario es inválido");
        }


        $idFiltrado = filter_var($candidato, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1],
        ]);

        if($idFiltrado === false){
            throw new InvalidArgumentException("El identificador de usuario debe ser un entero mayor que cero");
        }

        return $idFiltrado;
    }

    private const int MAXLONGNOMBRE = 100;
    public static function validarUsuarioNombre(mixed $id): string{
        
        
        if(!is_string($id)){
            throw new InvalidArgumentException("El nombre es inválido");    
        }
        $candidato = trim($id);

        if($candidato === ''){
            throw new InvalidArgumentException("El nombre no puede estar vacio");
        }
        if(mb_strlen($candidato, 'UTF-8') > self::MAXLONGNOMBRE){
            throw new InvalidArgumentException("El nombre excede la longitud máxima");
        }

        if(preg_match('/[\x00-\x1F\x7F]/u', $candidato) === 1){
            throw new InvalidArgumentException('El nombre contiene caracteres no permitidos');
        }

        return $candidato;
    }
    
    private const MAXLONGCORREO = 150;
    public static function validarUsuarioCorreo(mixed $correo): string{
        if(!is_string($correo)){
            throw new InvalidArgumentException('El correo es inválido');
        }

        $correoValidado = filter_var(trim($correo), FILTER_VALIDATE_EMAIL);
        if($correoValidado === false){
            throw new InvalidArgumentException('El correo es inválido');
        }

        if(mb_strlen($correoValidado, 'UTF-8')> self::MAXLONGCORREO){
            throw new InvalidArgumentException('El correo excede la longitud permitida');
        }

        return $correoValidado;
    }

    public static function validarUsuarioPassw(mixed $passw): string
    {
        if (!is_string($passw) || $passw === '' || strlen($passw) > 4096) {
            throw new InvalidArgumentException('Contraseña inválida');
        }
        return $passw;
    }

    public static function validarUsuarioRol(mixed $rol): string
    {
        if (!is_string($rol) || !in_array($rol, ['usuario', 'soporte', 'administrador'], true)) {
            throw new InvalidArgumentException('Rol inválido');
        }
        return $rol;
    }
}
