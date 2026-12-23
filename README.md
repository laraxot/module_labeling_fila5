# Labeling

**Etichettatura generica per l'ecosistema Laraxot: identificatori QR, barcode, RFID e NFC.**

Il modulo gestisce gli identificatori applicati a contenitori e unità di magazzino, i template di etichetta ZPL e PDF, le stampanti e lo storico delle stampe. È generico: le applicazioni ospiti (per esempio Roosko) decidono cosa etichettare e con quali regole.

## Struttura

Modulo nwidart/laravel-modules standard: `app/`, `config/`, `database/`,
`lang/`, `routes/`, `tests/`. Dipendenza dichiarata in `composer.json`: `chillerlan/php-qrcode`.

## Documentazione

- [Indice della documentazione](docs/README.md)

## Sviluppo

- Branch di lavoro: `dev`
- Stack: Laravel 13, Filament 5, PHP

## Contribuire

Apri una issue su [GitHub](https://github.com/laraxot/module_labeling_fila5/issues)
per proporre modifiche.

## Licenza

MIT, come dichiarato in `composer.json`.

## Confini
Identificatori (QR/barcode/RFID/NFC), template e stampe: gli oggetti etichettati restano dei moduli proprietari (Warehouse, Roosko, Processing).

## Documentazione
Manuali per tipo di utente in [`docs/manuals/`](docs/manuals/).
