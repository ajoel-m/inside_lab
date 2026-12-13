FROM php:8.4-apache

RUN apt-get update \
    && apt-get install -y --no-install-recommends iputils-ping \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo_mysql \
    && a2enmod rewrite

COPY docker/php/000-default.conf /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html
COPY . /var/www/html

RUN mkdir -p /var/www/html/logs /var/lib/inside_lab /var/lib/inside_lab_audit \
    && printf "FLAG{inside_lab_audit_trail_verified_2026}\nCONCLUSION: La puerta sellada de SA-01 nunca se abrio; la sesion de Carlos Montes quedo activa tras la verificacion de lectores (SA-238-T) y fue aprovechada mediante acceso tecnico heredado sin paso fisico por recepcion.\n" > /var/lib/inside_lab/evidencia_final.txt \
    && printf "2026-11-13 08:02:00 | rafael@intranet.local | TERM-02 | INICIO_TURNO\n2026-11-13 16:05:00 | rafael@intranet.local | TERM-02 | SALIDA_PLANTA\n2026-11-14 02:18:00 | rafael@intranet.local | TERM-04 | ACCESO_ANOMALO_FUERA_HORARIO\n2026-11-14 02:25:00 | soporte_legacy@intranet.local | TERM-04 | CONSULTA_LEGACY\n" > /var/lib/inside_lab_audit/auditoria_inmutable.log \
    && chown -R root:root /var/lib/inside_lab /var/lib/inside_lab_audit \
    && chmod 0444 /var/lib/inside_lab/evidencia_final.txt /var/lib/inside_lab_audit/auditoria_inmutable.log \
    && chown -R www-data:www-data /var/www/html/logs \
    && chmod -R 755 /var/www/html

EXPOSE 80
