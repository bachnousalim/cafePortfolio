FROM php:8.2-apache

# Installer les extensions PHP nécessaires
RUN apt-get update && apt-get install -y \
    unzip zip git curl libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo_mysql mbstring gd

# Activer mod_rewrite
RUN a2enmod rewrite

# Définir le répertoire public comme racine Apache
RUN sed -i 's|DocumentRoot /var/www/html|DocumentRoot /var/www/html/public|' /etc/apache2/sites-available/000-default.conf

# Définir le dossier de travail
WORKDIR /var/www/html

# Copier les fichiers Laravel
COPY . .

# Copier Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Installer les dépendances Laravel
RUN composer install --no-dev --optimize-autoloader

# Générer la clé Laravel
RUN php artisan key:generate

# Exécuter les migrations
RUN php artisan migrate --force

# Exécuter le seeder
RUN php artisan db:seed --class=UserSeeder

# Donner les bons droits
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

# Exposer le port
EXPOSE 80

# Lancer Apache
CMD ["apache2-foreground"]
