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

    private const int MINLONGPASSW = 8;
    private const int MAXLONGPASSW = 8;
    public static function validarUsuarioPassw(mixed $passw): bool{
        if(!is_string($passw)){
            throw new InvalidArgumentException('Contraseña inválida');
        }

        if(!$passw === ''){
            throw new InvalidArgumentException('La contraseña no puede estar vacía');
        }

        $longBytes = strlen($passw);

        if($longBytes < self::MINLONGPASSW || $longBytes > self::MAXLONGPASSW){
            throw new InvalidArgumentException(sprintf('La longitud de la contraseña debe estar entre %d y %d caracteres', self::MINLONGPASSW, self::MAXLONGPASSW));
        }

        return true;
    }

    private const MAXLONGROL = 20;
    public static function validarUsuarioRol(mixed $rol): string{
        if(!is_string($rol)){
            throw new InvalidArgumentException('Rol inválido');
        }
        $candidato = trim($rol);
        if($candidato === ''){
            throw new InvalidArgumentException('El rol no puede estar vacío');
        }
        if(preg_match('/\s/u', $candidato)===1){
            throw new InvalidArgumentException('Caracteres invalidos en el rol');
        }
        if(mb_strlen($candidato) >self::MAXLONGROL){
            throw new InvalidArgumentException('El rol excede la longitud máxima');
        }

        return $candidato;
    }

    

}