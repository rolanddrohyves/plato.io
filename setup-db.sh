#!/bin/bash

echo "=== Configuration de la base de données Platô.io ==="
echo ""

# Ajouter le PATH PostgreSQL
export PATH="$PATH:/c/Program Files/PostgreSQL/17/bin"

# Vérifier que PostgreSQL est accessible
if ! command -v psql &> /dev/null; then
    echo "❌ PostgreSQL n'est pas accessible dans le PATH"
    echo "Ajoutez : export PATH=\"\$PATH:/c/Program Files/PostgreSQL/17/bin\""
    exit 1
fi

echo "✅ PostgreSQL trouvé : $(psql --version)"
echo ""

# Créer la base de données
echo "1. Création de la base de données..."
echo "📌 Entrez le mot de passe PostgreSQL (postgres) :"

psql -U postgres -c "DROP DATABASE IF EXISTS platao_db;"
psql -U postgres -c "CREATE DATABASE platao_db ENCODING 'UTF8';"

if [ $? -eq 0 ]; then
    echo "✅ Base de données créée avec succès"
else
    echo "❌ Erreur lors de la création de la base de données"
    exit 1
fi

echo ""

# Vérifier
echo "2. Vérification de la base de données..."
psql -U postgres -c "\l" | grep platao_db

echo ""

# Exécuter les migrations
echo "3. Exécution des migrations..."
php artisan migrate

if [ $? -eq 0 ]; then
    echo "Migrations exécutées avec succès"
else
    echo "Erreur lors des migrations"
    exit 1
fi

echo ""

# Demander si on veut exécuter les seeders
read -p "4. Exécuter les seeders (admin) ? (o/N) " -n 1 -r
echo
if [[ $REPLY =~ ^[Oo]$ ]]; then
    php artisan db:seed
    if [ $? -eq 0 ]; then
        echo "Seeders exécutés avec succès"
    else
        echo "Erreur lors des seeders"
    fi
fi

echo ""
echo "=== Configuration terminée ! ==="
echo "   Vous pouvez maintenant lancer le serveur :"
echo "   php artisan serve"