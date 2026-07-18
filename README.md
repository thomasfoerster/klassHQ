# klassHQ

**Schülerverwaltung für Musikschulen, Nachhilfelehrer und Kursanbieter**

klassHQ ist eine moderne Verwaltungssoftware für Lehrkräfte und kleine Bildungseinrichtungen. Sie ermöglicht die einfache Verwaltung von Schülern, Unterrichtsterminen, Anwesenheit und Inventar.

## Features

### 📚 Schülerverwaltung
- Erfassung von Schülerdaten (Name, Kontakt, Adresse)
- Verwaltung von Erziehungsberechtigten für minderjährige Schüler
- Übersichtliche Schülerliste mit Suchfunktion

### 📅 Unterrichtsvereinbarungen
- Wiederkehrende Termine (wöchentlich, zweiwöchentlich, monatlich)
- Automatische Generierung von Einzelterminen
- Flexible Anpassung von Wochentag, Uhrzeit und Dauer

### 🗓️ Stundenplan / Dashboard
- Wochenansicht aller geplanten Unterrichtseinheiten
- Navigation zwischen Wochen
- Schneller Zugriff auf Schülerdetails

### ✅ Anwesenheitsverfolgung
- Status: Anwesend, Entschuldigt, Unentschuldigt
- Notizen zu jeder Unterrichtseinheit
- Historische Übersicht pro Schüler

### 📦 Inventarverwaltung
- Verwaltung von Gegenständen (Instrumente, Lehrmaterial, etc.)
- Ausleihe an Schüler mit Start- und Enddatum
- Übersicht über aktive Ausleihen

### 📝 Warteliste
- Öffentlich zugängliches Anmeldeformular
- Verwaltung von Interessenten
- Übernahme in die Schülerkartei mit einem Klick

### 🏢 Multi-Mandanten-fähig
- Jeder Benutzer verwaltet seine eigene "Company"
- Strikte Datentrennung zwischen Benutzern

### 🌍 Mehrsprachig
- Deutsch, Englisch, Tschechisch, Polnisch

## Tech Stack

- **Backend:** Laravel 12, PHP 8.2+
- **Frontend:** Livewire 3, Volt, Blade, Tailwind CSS 3
- **Datenbank:** MySQL 8
- **Auth:** Laravel Breeze

## Installation

### Voraussetzungen
- Docker (Desktop oder OrbStack)
- make

### Setup

```bash
# Environment konfigurieren
cp .env.example .env

# Alles bauen, starten und Datenbank mit Testdaten seeden
make all
```

PHP, npm/Vite, MySQL und Mailpit laufen komplett in Docker – lokal muss nichts davon installiert sein.

## Lokale Entwicklung

```bash
make up
```

### Wo läuft was?

| Dienst | URL |
|---|---|
| App | [http://localhost:8100](http://localhost:8100) |
| Vite Dev Server (HMR) | [http://localhost:5273](http://localhost:5273) |
| Mailpit UI (lokale Mails) | [http://localhost:8125](http://localhost:8125) |
| Mailpit SMTP | localhost:1125 |
| MySQL (Docker) | localhost:3406 |

Die Ports folgen dem Schema »Standardport + 100« (8000→8100, 5173→5273, 1025→1125, 8025→8125, 3306→3406), um Konflikte mit anderen lokalen Projekten zu vermeiden.

Die MySQL-Daten liegen in einem Docker-Volume (`mysql-data`) und überleben `make down`. Neben `klasshq` wird automatisch auch die Datenbank `klasshq_testing` für die Tests angelegt.

## Nützliche Befehle

```bash
make all         # Bauen, starten, Datenbank fresh seeden (Erststart)
make up          # Container starten
make down        # Container stoppen
make fresh       # Datenbank zurücksetzen und neu seeden
make test        # Tests ausführen
make logs        # Container-Logs verfolgen
make clear-cache # Laravel-Caches leeren

# Artisan-Befehle im Container ausführen
docker compose exec app php artisan <befehl>

# IDE Helper neu generieren (nach Model-Änderungen)
docker compose exec app php artisan ide-helper:generate
docker compose exec app php artisan ide-helper:models --nowrite
```

## IDE Setup

Das Projekt verwendet [barryvdh/laravel-ide-helper](https://github.com/barryvdh/laravel-ide-helper) für bessere Autovervollständigung in PHPStorm/VS Code.

Nach dem Klonen oder nach Model-Änderungen:

```bash
php artisan ide-helper:generate      # Generiert _ide_helper.php
php artisan ide-helper:models --nowrite  # Generiert _ide_helper_models.php
```

Die generierten Dateien (`_ide_helper.php`, `_ide_helper_models.php`) sind in `.gitignore` und müssen lokal generiert werden.

## Dokumentation

- [Laravel 12.x Docs](https://laravel.com/docs/12.x)
- [Livewire 3 Docs](https://livewire.laravel.com/docs)
- [Tailwind CSS Docs](https://tailwindcss.com/docs)

## Lizenz

Proprietär
