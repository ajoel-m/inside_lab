<?php
declare(strict_types=1);
final class ReporteValidation{
    public static function validarReporteId(mixed $id){
        if(!is_string($id)){
            throw new InvalidArgumentException('El identificador del reporte es inválido');
        }
        $candidato = trim($id); 
        if(!is_int($candidato)){
            throw new InvalidArgumentException('El identificador del reporte es inválido');
        }

        $idFiltrado = filter_var($candidato, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1], 
        ]);

        if($idFiltrado === false){
            throw new InvalidArgumentException('El identificador del reporte es inválido');
        }

        return $idFiltrado;

    }
}