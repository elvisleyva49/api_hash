# Imagen base de PHP con Apache
FROM php:8.2-apache

# Habilitar módulos necesarios de Apache
RUN a2enmod rewrite

# Configurar el DocumentRoot a /var/www/html
WORKDIR /var/www/html

# Copiar tu API al contenedor
# Si solo tienes api_hash.php en la carpeta, esto lo copia todo
COPY . /var/www/html

# Opcional: Si quieres que api_hash.php sea accesible como /
# puedes copiarlo como index.php también
RUN cp api_hash.php index.php

# Permisos (opcional pero recomendado)
RUN chown -R www-data:www-data /var/www/html

# Puerto por defecto de Apache
EXPOSE 80

# Comando por defecto para iniciar Apache
CMD ["apache2-foreground"]
