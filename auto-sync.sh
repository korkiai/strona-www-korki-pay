#!/bin/bash

# Skrypt automatycznego synchronizowania zmian z GitHub
# Uruchom: ./auto-sync.sh

echo "🔄 Uruchamianie automatycznej synchronizacji z GitHub..."

# Sprawdź czy jesteśmy w repozytorium git
if [ ! -d ".git" ]; then
    echo "❌ Błąd: Nie jesteś w repozytorium git!"
    exit 1
fi

# Funkcja do commitowania zmian
commit_changes() {
    local message="$1"
    echo "📝 Commitowanie zmian: $message"
    
    # Dodaj wszystkie zmiany
    git add .
    
    # Sprawdź czy są zmiany do commitowania
    if git diff --staged --quiet; then
        echo "ℹ️  Brak zmian do commitowania"
        return 0
    fi
    
    # Wykonaj commit
    git commit -m "$message"
    
    # Wyślij na GitHub
    echo "🚀 Wysyłanie na GitHub..."
    git push origin main
    
    if [ $? -eq 0 ]; then
        echo "✅ Zmiany zostały pomyślnie wysłane na GitHub!"
    else
        echo "❌ Błąd podczas wysyłania na GitHub"
        return 1
    fi
}

# Funkcja do monitorowania zmian
watch_changes() {
    echo "👀 Rozpoczynam monitorowanie zmian w plikach..."
    echo "💡 Naciśnij Ctrl+C aby zatrzymać"
    
    # Monitoruj zmiany w plikach (z wykluczeniem .git)
    fswatch -o --exclude='.git' . | while read f; do
        echo "📁 Wykryto zmiany w plikach..."
        
        # Poczekaj 2 sekundy na zakończenie edycji
        sleep 2
        
        # Commituj zmiany
        commit_changes "Auto-sync: $(date '+%Y-%m-%d %H:%M:%S')"
    done
}

# Sprawdź czy fswatch jest zainstalowany
if ! command -v fswatch &> /dev/null; then
    echo "❌ fswatch nie jest zainstalowany"
    echo "📦 Instaluję fswatch..."
    
    # Sprawdź system operacyjny
    if [[ "$OSTYPE" == "darwin"* ]]; then
        # macOS
        if command -v brew &> /dev/null; then
            brew install fswatch
        else
            echo "❌ Homebrew nie jest zainstalowany. Zainstaluj fswatch ręcznie:"
            echo "   brew install fswatch"
            exit 1
        fi
    else
        echo "❌ Nieznany system operacyjny. Zainstaluj fswatch ręcznie"
        exit 1
    fi
fi

# Menu wyboru
echo "🎯 Wybierz opcję:"
echo "1) Commit i push aktualnych zmian"
echo "2) Rozpocznij monitorowanie zmian (auto-sync)"
echo "3) Wyjście"

read -p "Twój wybór (1-3): " choice

case $choice in
    1)
        commit_changes "Manual sync: $(date '+%Y-%m-%d %H:%M:%S')"
        ;;
    2)
        watch_changes
        ;;
    3)
        echo "👋 Do widzenia!"
        exit 0
        ;;
    *)
        echo "❌ Nieprawidłowy wybór"
        exit 1
        ;;
esac
