# OhmFinder

OhmFinder ist eine Desktop-Anwendung zur Auswahl geeigneter Widerstandswerte aus den E-Reihen E12, E24 und E96. Sie berechnet Werte für Reihen- und Parallelschaltungen.

## Voraussetzungen

- Python 3
- Tkinter (unter Linux gegebenenfalls als separates Python-Paket zu installieren)

## Starten

Im Projektverzeichnis ausführen:

```bash
python3 main.py
```

## Verwendung und Funktionen

1. Schaltungsart **Series** (Reihe) oder **Parallel** (parallel) auswählen.
2. Den gewünschten Gesamtwiderstand in Ohm eingeben.
3. Die gewünschte E-Reihe auswählen. Standardmäßig ist E24 ausgewählt.
4. Die maximale Anzahl der Widerstände eingeben (unterstützt werden ein oder zwei).
5. Mit **Calculate** die Ergebnisse berechnen. Sie erscheinen in der Tabelle; bei zwei Widerständen wird zusätzlich zur Einzelkomponente die beste Kombination angezeigt.
6. Mit **Delete Table** die bisherigen Ergebnisse löschen.

Für jede Berechnung zeigt die Tabelle Schaltungsart, Zielwert, E-Reihe, Anzahl und Werte der verwendeten Widerstände sowie die prozentuale Abweichung vom Zielwert an. Der Infohinweis neben **Max. deviation (%)** erläutert die Abweichungsberechnung. Dieses Eingabefeld wird derzeit nicht zur Filterung der Ergebnisse verwendet.
