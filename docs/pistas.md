# Pistas Progresivas — Sala Aislada CTF

## Etapa 1: Investigar (Reporte reservado)
- **Conceptual**: Autenticación valida *quién eres*; autorización valida *qué puedes ver*.
- **Concreta**: El listado de `/api/reportes.php` filtra los reportes reservados, pero ¿qué ocurre si consultas un reporte individual por su `id` (`?id=12`, `SA-800-RES`)?

## Etapa 2: Consultar datos (Búsqueda secundaria)
- **Conceptual**: Cuando una entrada del usuario se concatena directamente en una consulta SQL, puede alterar su estructura.
- **Concreta**: Prueba el parámetro `?buscar=` en `/api/reportes.php` cerrando el paréntesis de la consulta y usando `UNION SELECT` sobre la tabla `usuarios` (5 columnas: `id, correo, clave, rol, es_legacy`).

## Etapa 3: Analizar una credencial
- **Conceptual**: Un hash rápido sin sal (como MD5) no es cifrado y puede revertirse con diccionarios si la contraseña es débil.
- **Concreta**: El hash de `soporte@salacontrol.local` corresponde a una contraseña sencilla con formato `PalabraAño!`.

## Etapa 4: Escalar privilegios (Recuperación de cuenta)
- **Conceptual**: La recuperación de contraseñas es parte crítica de la autenticación; si confía en identificadores enviados por el cliente, permite suplantación.
- **Concreta**: Con la sesión de `soporte@salacontrol.local`, revisa `/api/recuperar.php` usando la referencia interna (`REF-409`) obtenida en la Etapa 1 y el `usuario_id` de `mariana.rios@salacontrol.local` (`5`).

## Etapa 5: Ejecutar comandos (Diagnóstico administrativo)
- **Conceptual**: Concatenar parámetros en `shell_exec()` permite encadenar comandos del sistema.
- **Concreta**: En `/api/admin.php` (POST con `accion: "diagnostico"`), prueba `host` con `; cat /var/lib/inside_lab/evidencia_final.txt`.

## Etapa 6: Contrastar rastros
- **Concreta**: Compara `logs/` (escribible por `www-data`) con `/var/lib/inside_lab_audit/auditoria_inmutable.log` (solo lectura).
