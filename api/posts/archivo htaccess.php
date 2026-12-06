## Este archivo sirve como auxiliar a .htaccess, el cual no se muestra en el nextcloud.
## Hay que copiar esta archivo a uno que se llame .htaccess

RewriteEngine On

# No reescribir archivos o directorios reales
RewriteCond %{REQUEST_FILENAME} !-f
RewriteCond %{REQUEST_FILENAME} !-d

# Todas las demás peticiones se redirigen a index.php
RewriteRule ^ index.php [QSA,L]