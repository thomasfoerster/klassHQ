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
- PHP 8.2+
- Composer
- Node.js & npm
- MySQL 8

### Setup

```bash
# Dependencies installieren
composer install
npm install

# Environment konfigurieren
cp .env.example .env
php artisan key:generate

# Datenbank migrieren und mit Testdaten füllen
php artisan migrate:fresh --seed

# Assets bauen
npm run build
```

## Lokale Entwicklung

```bash
# Datenbank starten (z.B. mit DBngin oder Docker)

# Laravel Development Server
php artisan serve

# Vite Development Server (in separatem Terminal)
npm run dev
```

Die Anwendung ist dann unter [http://127.0.0.1:8000](http://127.0.0.1:8000) erreichbar.

## Nützliche Befehle

```bash
# Datenbank zurücksetzen und neu seeden
php artisan migrate:fresh --seed

# Cache leeren
php artisan optimize:clear

# Tests ausführen
php artisan test

# IDE Helper neu generieren (nach Model-Änderungen)
php artisan ide-helper:generate
php artisan ide-helper:models --nowrite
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
