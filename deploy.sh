#!/bin/bash

# Script de déploiement pour Render

echo "Starting deployment..."

# Exécuter les migrations
php artisan migrate --force

# Exécuter les seeders pour peupler la base de données
php artisan db:seed --force

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Démarrer le serveur Apache
apache2-foreground 