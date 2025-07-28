#!/bin/bash

# Script de déploiement pour Render

echo "Starting deployment..."

# Créer le fichier de base de données SQLite s'il n'existe pas
touch database/database.sqlite

# Exécuter les migrations
php artisan migrate --force

# Optimiser l'application
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Démarrer le serveur Apache
apache2-foreground 