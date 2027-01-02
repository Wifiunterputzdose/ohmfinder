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
4. Optional einen **Startwert** eingeben. Bei einem Wert größer null wird genau ein weiterer Widerstand gesucht und zusammen mit dem Startwert angezeigt. Das gilt für Reihen- und Parallelschaltung sowie unabhängig von der eingestellten maximalen Anzahl. Bei einer Reihenschaltung muss der Startwert kleiner, bei einer Parallelschaltung größer als der Zielwert sein; ein ungültiger Parallel-Startwert wird mit rotem Hinweistext gemeldet.
5. Die maximale Anzahl der Widerstände eingeben (unterstützt werden ein oder zwei). Ohne Startwert steuert diese Eingabe die normale Einzel- und Zweier-Suche. Mit Startwert wird immer nur ein zusätzlicher Widerstand gesucht; es wird kein dritter Widerstand berechnet.
6. Mit **Calculate** die Ergebnisse berechnen. Sie erscheinen in der Tabelle. Bei einem Startwert zeigt die Tabelle beide Widerstandswerte als Kombination an.
7. Mit **Delete Table** die bisherigen Ergebnisse löschen.

Für jede Berechnung zeigt die Tabelle Schaltungsart, Zielwert, E-Reihe, Anzahl und Werte der verwendeten Widerstände sowie die prozentuale Abweichung vom Zielwert an. Bei zwei Widerständen werden höchstens fünf Kombinationen mit der kleinsten absoluten Abweichung angezeigt. Ein positiver Startwert bleibt fest und wird jeweils mit einem möglichen zweiten Widerstand kombiniert. Abweichungen werden mit zwei Nachkommastellen angezeigt.

Der Infohinweis neben **Max. deviation (%)** erläutert die Abweichungsberechnung. Zweierkombinationen werden auch dann angezeigt, wenn ihre Abweichung den Grenzwert überschreitet; solche Kombinationen und Einzelwiderstände werden rot markiert.

## Einbindung in WordPress

- `main.html` enthält den Widget-Aufbau und die Styles. Den `<div id="ohmfinder-widget">...</div>`-Teil in einen Custom-HTML-Block einfügen und die CSS-Regeln unter **Zusätzliches CSS** eintragen. `<style>` und `<script>` nicht in den HTML-Block übernehmen.
- WordPress führt JavaScript aus Seiteninhalten oft nicht aus. Deshalb gibt `ohmfinder-code-snippet.php` die Rechnerlogik im Footer der Seite mit der ID 645 aus. Den Inhalt als PHP-Snippet in **Code Snippets** einfügen und aktivieren.
- `main.js` ist die separate JavaScript-Quelldatei; bei der Code-Snippets-Methode ist ihr Inhalt bereits im PHP-Snippet enthalten und muss nicht extra hochgeladen werden.
