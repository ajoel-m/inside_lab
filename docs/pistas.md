# Pistas Progresivas — Inside Lab CTF

## Etapa 1: Investigar (Reporte reservado)
- **Conceptual**: Autenticación valida *quién eres*; autorización valida *qué puedes ver*.
- **Concreta**: El listado de `/api/reportes.php` filtra los reportes reservados, pero ¿qué ocurre si consultas un reporte individual por su `id` (`?id=4`)?

## Etapa 2: Consultar datos (Búsqueda secundaria)
- **Conceptual**: Cuando una entrada del usuario se concatena directamente en una consulta SQL, puede alterar su estructura.
- **Concreta**: Prueba el parámetro `?buscar=` en `/api/reportes.php` con comillas simples y `UNION SELECT` sobre la tabla `usuarios` (5 columnas: `id, correo, clave, rol, es_legacy`).

## Etapa 3: Analizar una credencial
- **Conceptual**: Un hash rápido sin sal (como MD5) no es cifrado y puede revertirse con diccionarios o tablas arcoíris si la contraseña es débil.
- **Concreta**: El hash de `soporte@intranet.local` corresponde a una contraseña sencilla con formato `PalabraAño!`.

## Etapa 4: Escalar privilegios (Recuperación de cuenta)
- **Conceptual**: La recuperación de contraseñas es parte crítica de la autenticación; si confía en identificadores enviados por el cliente, permite suplantación.
- **Concreta**: Con la sesión de `soporte_legacy`, revisa `/api/recuperar.php` usando la referencia interna (`REF-REC-9042`) obtenida en la Etapa 1 y el `usuario_id` del administrador (`4`).

## Etapa 5: Ejecutar comandos (Diagnóstico administrativo)
- **Conceptual**: Concatenar parámetros en `shell_exec()` permite encadenar comandos del sistema.
- **Concreta**: En `/api/admin.php` (POST con `accion: "diagnostico"`), prueba `host` con `; cat /var/lib/inside_lab/evidencia_final.txt`.

## Etapa 6: Contrastar rastros
- **Concreta**: Compara `logs/` (escribible por `www-data`) con `/var/lib/inside_lab_audit/auditoria_inmutable.log` (solo lectura).
