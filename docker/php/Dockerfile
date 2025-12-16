# Usa una imagen base de PHP con Apache
FROM php:8.3-apache

# Instala herramientas necesarias para Node.js
RUN apt-get update && apt-get install -y \
    curl \
    gnupg

# Añade el repositorio de Node.js
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash -

# Instala Node.js
RUN apt-get install -y nodejs

# Actualiza NPM a su última versión globalmente
RUN npm install -g npm@latest

# Instalar dependencias del sistema y extensiones de PHP necesarias para Laravel
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    libpng-dev \
    libjpeg-dev \
    && rm -rf /var/lib/apt/lists/* \
    && docker-php-ext-install pdo pdo_mysql zip exif pcntl gd

# Instalar Composer globalmente
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copiar configuración personalizada de Apache
COPY ./apache.conf /etc/apache2/sites-available/000-default.conf

# Habilitar módulo 'rewrite' necesario para URLs limpias de Laravel
RUN a2enmod rewrite

# Establecer el directorio de trabajo
WORKDIR /var/www/html
