-- El flujo para crear la base de datos es el siguiente

-- 1. Crear la base de datos 
-- 2. Insertar los datos
-- 3. Crear un usuario para el backend de php

CREATE USER 'user'@'host' IDENTIFIED BY 'PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON `inside_lab`.* TO `user`@`host`;