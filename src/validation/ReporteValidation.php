<?php
declare(strict_types=1);
require_once __DIR__ . '/RegistroValidation.php';
final class ReporteValidation{

    public static function validarIdPositivo(mixed $id, string $mensaje):int{
        if(is_int($id)){
            $candidato = $id;
        } else if(is_string($id)){
            $candidato = trim($id);
        } else{
            throw new InvalidArgumentException($mensaje);
        }

        $idFiltrado = filter_var($candidato, FILTER_VALIDATE_INT,[
            'options' => ['min_range' =>1],
        ]);
        if($idFiltrado === false){
            throw new InvalidArgumentException($mensaje);
        }

        return $idFiltrado;
    }
    public static function validarReporteId(mixed $id):int{
        return self::validarIdPositivo($id, 'El identificador del reporte es inválido');

    }

    public static function validarUsuarioId(mixed $id):int{
        return self::validarIdPositivo($id, 'El identificador del usuario es inválido');

    }


    private const MAXLONGTITULO=150;
    public static function validarReporteTitulo(mixed $titulo):string{
        if(!is_string($titulo)){
            throw new InvalidArgumentException('El título es inválido');
        }
        $candidato = trim($titulo);
        if($candidato === ''){
            throw new InvalidArgumentException('El título no puede estar vacío');
        }
        if(preg_match('/[\r\n\t]/u', $candidato)===1){
            throw new InvalidArgumentException('El título contiene caracteres inválidos');
        }
        if(mb_strlen($candidato, 'UTF-8') > self::MAXLONGTITULO){
            throw new InvalidArgumentException(sprintf('El titulo excede la longitud máxima (%d caracteres)', self::MAXLONGTITULO));
        }

        return $candidato;
    }

    private const MAXLONGDETALLE=1024;
    public static function validarReporteDetalle(mixed $detalle):string{
        if(!is_string($detalle)){
            throw new InvalidArgumentException('El detalle es inválido');
        }
        $candidato = trim($detalle);
        if($candidato === ''){
            throw new InvalidArgumentException('El detalle no puede estar vacío');
        }
        if(mb_strlen($candidato, 'UTF-8') > self::MAXLONGDETALLE){
            throw new InvalidArgumentException(sprintf('El detalle excede la longitud máxima (%d caracteres)', self::MAXLONGDETALLE));
        }

        return $candidato;
    }

    public static function validarReporteReservado(mixed $es_reservado):bool{
        if(is_bool($es_reservado)){
           return $es_reservado; 
        }

        if(is_int($es_reservado)){
            if($es_reservado ===1 || $es_reservado ===0){
                return $es_reservado ===1;
            }
            throw new InvalidArgumentException('El campo de reserva es inválido');
        }

        if(is_string($es_reservado)){
            $limpio = trim($es_reservado);
            if($limpio === '1' || $limpio=== '0'){
                return $limpio === '1';
            }
        }
        throw new InvalidArgumentException('El campo de reserva es inválido');
    }

    public static function validarReporteFecha(mixed $fecha): ?DateTimeImmutable
    {
        return RegistroValidation::registroValidarFecha($fecha);
    }

    public static function validarCodigo(mixed $codigo): string
    {
        if (!is_string($codigo)) {
            throw new InvalidArgumentException('El código es inválido');
        }
        $codigo = trim($codigo);
        if ($codigo === '' || mb_strlen($codigo, 'UTF-8') > 40) {
            throw new InvalidArgumentException('El código debe tener entre 1 y 40 caracteres');
        }
        return $codigo;
    }
}
