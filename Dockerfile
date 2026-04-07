# 1. Imagen base oficial de PHP con Apache
FROM php:7.4-apache

# 2. Instalar extensiones necesarias para MariaDB
RUN docker-php-ext-install pdo_mysql mysqli

# 3. Habilitar mod_rewrite de Apache (para URLs limpias)
RUN a2enmod rewrite

# 4. Instalar git para clonar repositorios
RUN apt-get update && apt-get install -y git && rm -rf /var/lib/apt/lists/*

# 5. Configurar el directorio de trabajo
WORKDIR /var/www/html

# 6. Clonar el repositorio desde GitHub (opcional)
# Si quieres que se clone automáticamente, descomenta la siguiente línea:
# RUN git clone https://github.com/churquiruben/tw2-vehiculos-crud.git .

# 7. Copiar archivos locales (si no usas git clone)
COPY ./html/ /var/www/html/

# 8. Dar permisos correctos
RUN chown -R www-data:www-data /var/www/html && \
    chmod -R 755 /var/www/html

# 9. Exponer el puerto 80
EXPOSE 80

# 10. Comando para iniciar Apache
CMD ["apache2-foreground"]
