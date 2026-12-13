USE inside_lab;

INSERT INTO usuarios (id, nombre, correo, clave, rol) VALUES
(1, 'Andrea Pachas', 'andrea.pachas@salacontrol.local', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'usuario'),
(2, 'Diego Paredes', 'diego.paredes@salacontrol.local', '$2y$12$LG.th8dkmOZCvUJi/D1a6uHM8nvW9IZO7KePRckE.V8K0PW5Mbnka', 'usuario'),
(3, 'Lucia Benitez', 'lucia.benitez@salacontrol.local', '$2y$12$bIp1y4jb5fdcTPwuZ13Kr.8wEO91JmBMb87zWU0qTK3yCS40FXY9e', 'usuario'),
(4, 'Carlos Montes', 'carlos.montes@salacontrol.local', '$2y$12$QKRYVZqPNYeNqabYnRd0/Ob1AKqSl.JaHwO/mMDy2G7uDiKjwzA6u', 'usuario'),
(5, 'Mariana Rios', 'mariana.rios@salacontrol.local', '$2y$12$LLwbX.I2NQi70zbNQS2WQ.S5hYe4rF2KeI3FdiNG1avoPq.UAuMMa', 'administrador'),
(6, 'Jorge Herrera', 'jorge.herrera@salacontrol.local', '$2y$12$A7ECQ5B3z2kzJqqWNw6ONORDSyvd8zWg9tsc12TZYnB1udqnqcelu', 'usuario'),
(7, 'Rafael Medina', 'rafael.medina@salacontrol.local', '$2y$12$4/Jmw4jRAUA8f6crEor47u0u4HbUkcWEmA.BGZeTHLoxSpsfqNMo2', 'usuario'),
(8, 'Elena Quiroga', 'elena.quiroga@salacontrol.local', '$2y$12$SL0mLd9jWxutbUphWQUhh.JtdlMb7kNETLX/9hewCTTlagKt.S6d2', 'usuario');

INSERT INTO usuarios (id, nombre, correo, clave, rol, es_legacy, codigo_recuperacion) VALUES
(9, 'Mantenimiento Lectores SA-01', 'soporte@salacontrol.local', 'b73eae5d66accc5b54b260fab09e4831', 'soporte', 1, NULL);

UPDATE usuarios SET codigo_recuperacion = 'REF-409' WHERE id = 5;

INSERT INTO reportes (id, usuario_id, codigo_clave, titulo, detalle, es_reservado, creado_en) VALUES
(1, 1, 'SA-201-N', 'Verificacion de cerradura electromagnetica Sala Aislada', 'Prueba de bloqueo y liberacion manual a las 08:10. Tiempo de respuesta 0.4s, sin fallos.', 0, '2026-12-01 08:15:00'),
(2, 2, 'SA-204-S', 'Mantenimiento de camara infrarroja pasillo sur', 'Limpieza de lente y ajuste de enfoque sobre acceso principal del bloque 2.', 0, '2026-12-01 09:30:00'),
(3, 3, 'SA-209-C', 'Control de inventario de llaves fisicas de contingencia', 'Todas las llaves en cajetin sellado; sello numerado 77412 verificado sin alteraciones.', 0, '2026-12-01 11:05:00'),
(4, 4, 'SA-213-E', 'Registro de licencia medica programada - Carlos Montes', 'Licencia aprobada desde el 2026-12-02 a las 00:00 hasta el 2026-12-06 a las 23:59 por reposo ocular.', 0, '2026-12-01 15:40:00'),
(5, 1, 'SA-218-N', 'Revision de sensores de presion diferencial en Sala Aislada', 'Presion positiva estable en +18 Pa; sellado perimetral sin fugas detectadas.', 0, '2026-12-01 18:20:00'),
(6, 6, 'SA-222-T', 'Cambio de turno nocturno en consola de monitoreo', 'Se recibe consola sin alertas pendientes; enlace de video local operativo.', 0, '2026-12-01 22:05:00'),
(7, 2, 'SA-227-S', 'Prueba de respaldo en bateria de consola secundaria', 'Autonomia estimada de 6 horas ante corte de energia; carga al 100 por ciento.', 0, '2026-12-02 07:50:00'),
(8, 3, 'SA-231-C', 'Auditoria rutinaria de pases de visitante temporales', 'Se cerraron 9 pases diurnos; queda pendiente devolucion de pase temporal #P-19.', 0, '2026-12-02 10:15:00'),
(9, 8, 'SA-236-A', 'Actualizacion de reglas de firewall en segmento interno', 'Sin cambios en politicas de red; latencia interna promedio de 1.8 ms.', 0, '2026-12-02 13:45:00'),
(10, 1, 'SA-240-N', 'Chequeo de microfono ambiental y registro de audio', 'Grabacion local activa en particion /var/log/sala; espacio libre 64 GB.', 0, '2026-12-02 17:10:00'),
(11, 6, 'SA-245-T', 'Observacion de ruido en terminal de Sala Aislada', 'A las 01:52 se detecto sesion activa en terminal SA-01 asociada a usuario con licencia vigente.', 0, '2026-12-03 02:05:00'),
(12, 5, 'SA-800-RES', 'Nota reservada sobre duplicidad de identificador', 'Se detectaron dos sesiones con patron identico y distinto origen local; revisar traza REF-409.', 1, '2026-12-03 08:30:00'),
(13, 2, 'SA-251-S', 'Inspeccion de tablero electrico auxiliar', 'Carga equilibrada entre fases L1, L2 y L3; temperatura de disipadores normal.', 0, '2026-12-03 11:20:00'),
(14, 7, 'SA-777-ESP', 'Entrada de verificacion cruzada - Sala Aislada', 'La consola SA-01 registro autenticacion valida mientras la credencial fisica permanecia en recepcion. Clave: SALA-777.', 1, '2026-12-03 01:48:00'),
(15, 8, 'SA-259-A', 'Revision de logs de autenticacion matutina', 'Se observaron reintentos fallidos desde subred interna antes del turno de la manana.', 0, '2026-12-03 14:50:00'),
(16, 3, 'SA-264-C', 'Actualizacion de directorio de extensiones internas', 'Sin modificaciones en cuentas privilegiadas; listado de extensiones sincronizado.', 0, '2026-12-03 16:40:00'),
(17, 1, 'SA-270-N', 'Cierre de bitacora de dia y verificacion de respaldos', 'Copia local completada sin advertencias; checksum verificado.', 0, '2026-12-03 21:15:00'),
(18, 5, 'SA-812-RES', 'Observacion de acceso no coincidente con licencia', 'El usuario id=4 figura de licencia desde el 2 de diciembre, pero consta actividad en Sala Aislada; verificar REF-409.', 1, '2026-12-04 09:05:00'),
(19, 6, 'SA-276-T', 'Reporte de desconexion breve en terminal de guardia', 'Caida de 45 segundos en enlace local; reconexion automatica con mismo identificador previo.', 0, '2026-12-04 03:12:00'),
(20, 2, 'SA-282-S', 'Control de temperatura y humedad en archivo fisico', 'Humedad relativa 46 por ciento, temperatura 18.8 C; condiciones dentro del rango.', 0, '2026-12-04 12:30:00'),
(21, 8, 'SA-288-A', 'Pruebas de recuperacion ante fallo de servicio web', 'Reinicio limpio de servicio PHP/MariaDB en entorno de pruebas; sin perdida de tablas.', 0, '2026-12-04 15:20:00'),
(22, 7, 'SA-789-ESP', 'Segundo registro cruzado de terminal SA-01', 'La sesion activa en Sala Aislada empleo un parametro de contexto previo a la apertura del turno. Codigo: ECO-409.', 1, '2026-12-04 01:55:00'),
(23, 3, 'SA-294-C', 'Conciliacion semanal de tarjetas de proximidad', 'Ninguna tarjeta reportada como extraviada; dos tarjetas pendientes de renovacion.', 0, '2026-12-04 18:00:00'),
(24, 1, 'SA-301-N', 'Revision de alertas de puerta de Sala Aislada', 'Unicamente dos aperturas autorizadas en horario diurno; cierre automatico correcto.', 0, '2026-12-05 08:40:00'),
(25, 5, 'SA-825-RES', 'Directiva interna sobre trazas de auditoria', 'Mantener integridad de registros y revisar cualquier acceso desde cuentas inactivas o con licencia.', 1, '2026-12-05 10:15:00'),
(26, 6, 'SA-238-T', 'Entrega de consola al turno nocturno', 'Se entrega SA-01 con el lector de proximidad pendiente de revision. Rafael Medina presta apoyo para comprobar la continuidad del registro; la consola conserva el contexto del turno anterior hasta completar la verificacion.', 0, '2026-12-02 22:10:00');

INSERT INTO registros (id, usuario_id, accion, fecha) VALUES
(1, 1, 'LOGIN_EXITOSO terminal=RECEPCION_01', '2026-12-01 08:00:12'),
(2, 1, 'CREAR_REPORTE codigo=SA-201-N', '2026-12-01 08:16:03'),
(3, 2, 'LOGIN_EXITOSO terminal=SUR_02', '2026-12-01 09:15:44'),
(4, 2, 'CREAR_REPORTE codigo=SA-204-S', '2026-12-01 09:31:10'),
(5, 3, 'LOGIN_EXITOSO terminal=CENTRAL_01', '2026-12-01 10:50:00'),
(6, 4, 'REGISTRO_LICENCIA desde=2026-12-02', '2026-12-01 15:41:20'),
(7, 1, 'CONSULTA_REPORTES filtro=todos', '2026-12-01 18:22:05'),
(8, 6, 'LOGIN_EXITOSO terminal=GUARDIA_NOCHE', '2026-12-01 21:55:19'),
(9, 6, 'CREAR_REPORTE codigo=SA-222-T', '2026-12-01 22:06:00'),
(10, 2, 'LOGIN_EXITOSO terminal=SUR_02', '2026-12-02 07:40:12'),
(11, 3, 'CONSULTA_REPORTES filtro=pases', '2026-12-02 10:18:30'),
(12, 8, 'LOGIN_EXITOSO terminal=ADMIN_RED', '2026-12-02 13:30:00'),
(13, 4, 'ACCESO_SALA_AISLADA ref=SA-01_NOCTURNO', '2026-12-03 01:47:55'),
(14, 7, 'SINCRONIZACION_TRAZA codigo=SALA-777', '2026-12-03 01:48:02'),
(15, 6, 'CREAR_REPORTE codigo=SA-245-T', '2026-12-03 02:06:14'),
(16, 5, 'LOGIN_EXITOSO terminal=AUDITORIA_01', '2026-12-03 08:20:00'),
(17, 5, 'VER_AUDITORIA_COMPLETA ref=REF-409', '2026-12-03 08:31:45'),
(18, 8, 'CONSULTA_LOGS_ACCESO estado=parcial', '2026-12-03 14:52:10'),
(19, 4, 'CONSULTA_SALA_AISLADA ref=SA-01_NOCTURNO', '2026-12-04 01:54:40'),
(20, 7, 'SINCRONIZACION_TRAZA codigo=ECO-409', '2026-12-04 01:55:03'),
(21, 6, 'RECONEXION_SESION terminal=GUARDIA_NOCHE', '2026-12-04 03:12:30'),
(22, 2, 'CREAR_REPORTE codigo=SA-282-S', '2026-12-04 12:31:12'),
(23, 8, 'REINICIO_ENTORNO_PRUEBAS', '2026-12-04 15:25:00'),
(24, 1, 'LOGIN_EXITOSO terminal=RECEPCION_01', '2026-12-05 08:30:05'),
(25, 5, 'AUDITORIA_INCIDENTE_SALA_AISLADA ref=REF-409', '2026-12-05 10:18:22');
