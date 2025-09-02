#!/bin/bash

# Prosty skrypt do synchronizacji z GitHub
# Uruchom: ./sync.sh "Opis zmian"

echo "🔄 Synchronizacja z GitHub..."

# Sprawdź czy podano opis zmian
if [ -z "$1" ]; then
    echo "❌ Podaj opis zmian: ./sync.sh 'Opis zmian'"
    exit 1
fi

MESSAGE="$1"

# Dodaj wszystkie zmiany
echo "📝 Dodawanie zmian..."
git add .

# Sprawdź czy są zmiany
if git diff --staged --quiet; then
    echo "ℹ️  Brak zmian do commitowania"
    exit 0
fi

# Wykonaj commit
echo "💾 Commitowanie: $MESSAGE"
git commit -m "$MESSAGE"

# Wyślij na GitHub
echo "🚀 Wysyłanie na GitHub..."
git push origin main

if [ $? -eq 0 ]; then
    echo "✅ Zmiany zostały pomyślnie wysłane na GitHub!"
    echo "🔗 Repozytorium: https://github.com/korkiai/strona-www-korki-pay"
else
    echo "❌ Błąd podczas wysyłania na GitHub"
    exit 1
fi
