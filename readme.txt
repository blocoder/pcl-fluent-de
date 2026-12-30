=== PC'L Übersetzungen für Fluent-Plugins ===
Contributors: blocoder
Tags: fluentcommunity, fluentcrm, fluentauth, fluentsmtp, fluentsnippets, deutsch
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 2.6.46
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Deutsche Übersetzungen für neun Fluent-Plugins – die vor dem offiziellen Sprachpaket laden. Jede einzeln abschaltbar.

== Description ==

13.444 übersetzte Zeichenketten für neun Plugins, ausgeliefert als ein Plugin statt über Loco Translate. Für FluentCRM, FluentSMTP und FluentSnippets zusätzlich in der Sie-Anrede.

**Warum das nötig ist:** WordPress fragt für eine Textdomain mehrere Kataloge der Reihe nach ab und nimmt die erste Datei, die eine Zeichenkette kennt. Wer zuerst lädt, gewinnt. Dieses Plugin lädt auf `plugins_loaded` mit Priorität 1 – vor dem Sprachpaket von wordpress.org. Damit hält die eigene Terminologie, und das Sprachpaket füllt nur noch Lücken.

**Wie übersetzt wurde:** Du-Form. `Space` heißt Forum, `Member` heißt Mitglied. Ein eigenes Glossar sorgt für Konsistenz, jede Zeichenkette ist von Hand nachgearbeitet.

Das Plugin legt außerdem den Zustimmungs-Link bei der Registrierung auf die echte Seite mit den Nutzungsbedingungen.

Unabhängiges Projekt, keine Verbindung zu WPManageNinja.

== Installation ==

1. Das ZIP aus den GitHub-Releases herunterladen – aus dem Bereich „Releases“, nicht über „Code → Download ZIP“. Im Quellcode-Archiv fehlen die gebauten Kataloge.
2. Im Backend unter Plugins → Installieren → Plugin hochladen einspielen und aktivieren.

Die Seite muss auf `de_DE` stehen. Das Sprachpaket von wordpress.org muss nicht deinstalliert werden.

Ab Version 1.5.0 meldet sich jedes weitere Update von selbst.

== Frequently Asked Questions ==

= Muss ich das offizielle Sprachpaket entfernen? =

Nein. Es bleibt aktiv und deckt rund 950 Zeichenketten ab, die sonst englisch blieben. Es kommt nur dort zum Zug, wo dieses Plugin nichts hat.

= Wird das Paket auf Echtheit geprüft? =

Nein. WordPress bringt dafür einen Rahmen mit, wendet ihn aber nur auf Downloads von wordpress.org an. Was das Paket schützt, ist HTTPS und GitHub.

= Warum erscheinen einzelne Texte englisch? =

Ein Katalog gehört zu einer Plugin-Version. Ändert der Hersteller einen englischen Text, ist das für gettext ein neuer Schlüssel, und der alte fällt aus dem Katalog. Am besten erst die Fluent-Plugins aktualisieren, dann dieses.

= Gibt es eine Sie-Fassung? =

Für FluentCRM, FluentSMTP und FluentSnippets ja. Steht die Seite auf `de_DE_formal`, wird sie geladen – und seit 2.3.0 lässt sie sich auch auf einer Du-Seite für diese Plugins erzwingen (Spalte „Anrede“ in den Einstellungen). Die übrigen sechs Kataloge gibt es nur in der Du-Form; seit 2.4.0 laden sie dort in der Du-Fassung, statt englisch zu bleiben.

= Kann ich einzelne Übersetzungen abschalten? =

Ja, jede für sich. Drei Zustände je Plugin: „Deutsche Übersetzung aktiv“ (Vorgabe, schaltet sich ein, sobald das Plugin da ist), „Fremde Übersetzung“ (unsere Fassung weg, das Sprachpaket von wordpress.org greift weiter) und „Keine Übersetzung zulassen“ (das Plugin bleibt englisch).

== Changelog ==

= 2.6.46 =
* FluentAuth 3.3.2: 39 neue Texte übersetzt, vor allem die Auswahl, welche Rollen Anwendungspasswörter nutzen dürfen, und die gemeinsame Anmeldesicherheit für Multisite-Netzwerke.
* Setzt **FluentAuth 3.3.2** voraus, sonst wie 2.6.45. Mit FluentAuth 3.2.2 stünden 14 Texte englisch da.

= 2.6.45 =
* FluentAuth 3.2.2: 54 neue Texte übersetzt, darunter die vollständige Sperre der Datei xmlrpc.php, Registrierungen im Aktivitätsprotokoll und neu formulierte Hinweise zu Passkeys und Zwei-Faktor-Anmeldung.
* FluentAuth: Der Nachtrag für vier fehlende Beschriftungen entfällt, FluentAuth liefert sie inzwischen selbst.
* Setzt **FluentAuth 3.2.2** voraus, sonst wie 2.6.44. Mit FluentAuth 3.2.0 stünden 47 Texte englisch da.

= 2.6.44 =
* FluentSMTP 2.6.0: 81 neue Texte übersetzt, in beiden Anreden. Neu sind vor allem die Hinweise, was bei einem fehlgeschlagenen SMTP-Versand zu prüfen ist, das automatische Wiederholen nach 5 Minuten und die Benachrichtigungen über Microsoft Teams, einen eigenen Webhook oder einen eigenen Slack-Webhook.
* FluentCommunity: Der Nachtrag für zwei „Powered by“-Beschriftungen entfällt, FluentCommunity liefert sie seit 2.19.0 selbst.
* Setzt **FluentSMTP 2.6.0** voraus, sonst wie 2.6.42. Mit FluentSMTP 2.5.0 stünden fünf Texte englisch da.

= 2.6.43 =
* FluentCRM: Die E-Mail-Vorschau ist im Dark Mode wieder lesbar. Sie bekommt einen weißen Hintergrund, die E-Mail selbst bleibt unverändert.
* Kataloge unverändert, Voraussetzungen wie 2.6.42.

= 2.6.42 =
* FluentCommunity 2.19.0: 184 neue Texte übersetzt, vor allem die neuen Blöcke für WordPress-Seiten (Kurskachel, Kursgliederung, Kurskatalog, Community-Beiträge und Community-Foren), Preise je Abrechnungszeitraum, die Bildbetrachter und das Pflichtfeld „Kategorie“ beim Veröffentlichen.
* FluentCommunity Pro 2.19.0: ein neuer Text.
* FluentSnippets 10.60: 74 neue Texte, in beiden Anreden. Die Oberfläche ist neu formuliert, 89 alte Texte sind entfallen.
* Setzt **FluentCommunity 2.19.0** und **FluentSnippets 10.60** voraus, sonst wie 2.6.41. Mit FluentCommunity 2.18.0 stünden 20 Texte englisch da, mit FluentSnippets 10.58 rund 90. Erst die Plugins aktualisieren, dann dieses Plugin.

= 2.6.41 =
* FluentEvent 1.4.0: 68 neue Texte übersetzt, vor allem gespeicherte Veranstaltungsorte mit Adresse und Karte sowie hybride Events. Der „Meeting-Link“ heißt jetzt wie im Original „Online-Link“.
* Setzt **FluentEvent 1.4.0** voraus, sonst wie 2.6.40 **FluentCommunity 2.18.0**, **Fluent Messaging 2.18.0**, **FluentCRM 3.3.7** und **FluentSMTP 2.5.0**. Mit FluentEvent 1.3.0 oder älter können einzelne Texte englisch erscheinen.

= 2.6.40 =
* FluentCommunity und Pro 2.18.0: 506 und 84 neue Texte übersetzt. Neu sind vor allem die umgebauten Einstellungen, der E-Mail-Editor mit seinen Vorlagen, die Einstellungen für das Aussehen der E-Mails und „Hilfreich“ bei Kursbewertungen.
* Fluent Messaging 2.18.0: 38 neue Texte, vor allem die Chat-Einstellungen (wer Nachrichten schreiben darf) und das Antworten auf Nachrichten.
* Zwei Beschriftungen zum „Powered by“-Hinweis fehlen in der Textliste von FluentCommunity 2.18.0 und blieben englisch. Das Plugin trägt sie nach.
* Setzt **FluentCommunity 2.18.0** und **Fluent Messaging 2.18.0** voraus, dazu wie 2.6.38 **FluentCRM 3.3.7** und **FluentSMTP 2.5.0**.

= 2.6.39 =
* FluentCommunity: Die Pfeile im Beitragsfenster heißen „Neuerer Beitrag“ und „Älterer Beitrag“ statt „Vorheriger Beitrag“ und „Nächster Beitrag“. Das passt zur üblichen Sortierung nach „Neueste“.
* Der Ersatz für das CRM-Profil in FluentCommunity entfällt: FluentCommunity Pro 2.17 baut dieses Profil anders, der Ersatz griff nicht mehr.
* Setzt wie 2.6.38 **FluentCRM 3.3.7**, **FluentSMTP 2.5.0** und **FluentCommunity 2.17.0** voraus.

= 2.6.38 =
* FluentCRM 3.3.7: 37 neue Texte übersetzt, darunter das Suchfenster der Werkzeugleiste, die Zeiträume im Dashboard, der Vorlagen-Editor, die SmartCode-Suche und die Zwischenseite für Links in E-Mails. 31 bisher getrennte Einzahl- und Mehrzahltexte sind jetzt echte Plurale („%s Kontakt“ / „%s Kontakte“).
* Der eigene Nachtrag fürs Suchfenster entfällt: FluentCRM liefert die drei Texte jetzt selbst.
* Setzt **FluentCRM 3.3.7** voraus (33 Texte von 3.3.5 sind entfallen), dazu wie 2.6.37 **FluentSMTP 2.5.0** und **FluentCommunity 2.17.0**.

= 2.6.37 =
* FluentSMTP 2.5.0: 129 neue Texte übersetzt. Neu sind vor allem Schritt-für-Schritt-Anleitungen neben jedem Anbieter, der Tarifstatus bei toSend, Hinweise zum erneuten Senden aus dem Protokoll und eine Benachrichtigung, wenn die Ausweichverbindung eingesprungen ist. Namen und Menüpunkte der Anbieter bleiben im Original.
* Setzt **FluentSMTP 2.5.0** voraus (42 Texte von 2.4.5 sind entfallen), dazu wie 2.6.33 **FluentCommunity 2.17.0**.

= 2.6.36 =
* Fluent Messaging: Der Betreff der Chat-Benachrichtigung heißt bei mehreren Nachrichten „(3) neue Chat-Nachrichten für Dich!“ statt „(3) neue Nachrichten in Deinem Postfach“, passend zur Einzahl.
* Setzt wie 2.6.33 **FluentCommunity 2.17.0** voraus.

= 2.6.35 =
* FluentCommunity: Die E-Mail, die an alle Mitglieder eines Forums geht, trägt oben „An alle im Forum“ statt „Ankündigung“, der Knopf heißt „Kommentieren“, und der Fuß sagt, dass man solche Rundmails in den E-Mail-Einstellungen abbestellen kann.
* Setzt wie 2.6.33 **FluentCommunity 2.17.0** voraus.

= 2.6.34 =
* FluentCommunity: Die Überschrift im Eingabefenster für Beiträge heißt „Neuer Beitrag“. Die bisherige war auf dem Handy zu lang und wurde abgeschnitten.
* Setzt wie 2.6.33 **FluentCommunity 2.17.0** voraus.

= 2.6.33 =
* FluentCommunity und Pro 2.17.0 nachgezogen: 334 neue Texte, vor allem die neu gestalteten E-Mails, der Import von LearnDash-Kursen, Antworten auf und Freigabe von Kursbewertungen und die Freischaltung je Lektion.
* Der Schutz davor, dass Handys den Verifizierungscode als Telefonnummer verlinken, arbeitet jetzt mit der neuen Code-Box von FluentCommunity 2.17 zusammen. Vorher hätte er sie durch den alten Fließtext ersetzt.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCommunity 2.17.0** voraus. Mit FluentCommunity 2.16.0 stünden 41 Texte wieder englisch da, vor allem in den E-Mails. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 2.6.32 =
* FluentAuth 3.2.0 nachgezogen: 143 neue Texte, vor allem die Übersicht der Anwendungspasswörter mit Widerrufen, die Dauer von „Angemeldet bleiben“, die Seite „Über FluentAuth“, die Anmeldung über LinkedIn und die Hinweis-Mails an die Verwaltung, die jetzt selbst übersetzbar sind. 50 Texte sind jetzt Plural-Einträge.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentAuth 3.2.0** voraus. Mit FluentAuth 3.1.1 stünden 51 Texte wieder englisch da. Erst FluentAuth aktualisieren, dann dieses Plugin.

= 2.6.31 =
* FluentCommunity und FluentMessaging: Das Blockieren eines Mitglieds heißt durchgehend „blockieren“ („Blockiert“, „Blockierung aufheben“) statt mal „blocken“, mal „blockieren“. Der Hinweis vor dem Blockieren sagt jetzt richtig, dass das blockierte Mitglied nicht mehr mit Dir interagieren kann.
* Setzt wie 2.6.30 **FluentCommunity 2.16.0** und **FluentEvent 1.2.0** voraus.

= 2.6.30 =
* FluentCommunity und Pro 2.16.0 nachgezogen: 250 neue Texte, vor allem Kursbewertungen mit Sternen, das Sperren eines Mitglieds samt Löschen seiner Inhalte, Admin-Notizen und Schnellaktionen im Profil, neue Kacheln in den Analysen und fünf neue Farbschemata.
* FluentEvent 1.2.0 nachgezogen: 60 neue Texte, vor allem die Warteliste für ausgebuchte Events, Massenaktionen für Gäste und das Duplizieren eines Events.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCommunity 2.16.0** und **FluentEvent 1.2.0** voraus. Mit FluentCommunity 2.15.0 stünden 25 Texte wieder englisch da, vor allem Titel der Analysen. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 2.6.29 =
* FluentCRM: Die Auswahlfelder unter Einstellungen > Datenschutz zeigen den Zustand „Aktiviert“ oder „Deaktiviert“ statt der Befehle „Aktivieren“ und „Deaktivieren“.
* Setzt wie 2.6.28 **FluentCRM 3.3.5** voraus.

= 2.6.28 =
* FluentCRM 3.3.5 nachgezogen: 209 neue Texte, vor allem das neue Audit-Protokoll (experimentell, standardmäßig aus), die Anbindung an KI-Agenten über MCP und FluentHub, neue Filter in der Kontaktliste und weitere Einträge im Integrationskatalog.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCRM 3.3.5** voraus. Mit FluentCRM 3.3.1 stünden sieben Texte wieder englisch da, darunter die Klick-, Öffnungs- und Abmeldezahlen einer Kampagne. Erst FluentCRM aktualisieren, dann dieses Plugin.

= 2.6.27 =
* FluentCommunity und Pro 2.15.0 nachgezogen: 111 neue Texte, vor allem die Anbindung an KI-Agenten über MCP und FluentHub, Fotos mit Bildbeschreibung in Beiträgen und das neue Menü im WordPress-Backend.
* FluentEvent 1.1.0 nachgezogen: 64 neue Texte, vor allem Plätze und Ausbuchung, Countdown bis zum Beginn und das Teilen eines Events.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCommunity 2.15.0** und **FluentEvent 1.1.0** voraus. Mit FluentCommunity 2.14.0 stünden sechs Texte wieder englisch da, darunter „Upload“. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 2.6.26 =
* FluentCommunity: Die Zeile für Ankündigungen in den Benachrichtigungs-Einstellungen heißt jetzt „Foren-Rundmails von Admins“.

= 2.6.25 =
* FluentEvent 1.0.1 neu im Paket: das Zusatz-Plugin für Events, das FluentCommunity Pro ab 2.14.0 nachinstalliert, vollständig übersetzt (615 Texte). „Event“ und „Zusage“ wie im PC’L Kalender.
* FluentCommunity und Pro 2.14.0 nachgezogen: 287 neue Texte, darunter die Checkliste „Erste Schritte“, Kurse mit späterem Startdatum, Ankündigungen per E-Mail und das Favicon.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCommunity 2.14.0** voraus. Mit 2.13.0 stünden 119 Texte wieder englisch da. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 2.6.24 =
* FluentCommunity 2.13.0 und Pro 2.13.0: 636 neue Texte übersetzt. Neu sind vor allem die Zertifikate für abgeschlossene Kurse (Vorlagen-Editor, Prüfseite, Mail, Open Badge), Quiz mit Versuchen, Zeitlimit und Bewertung durch die Kursleitung, die neue Suche und eine Anleitung zum Freischalten blockierter Benachrichtigungen. „Instructor“ heißt jetzt „Kursleitung“.
* FluentSMTP 2.4.5: 29 neue Texte übersetzt, vor allem zu Anhängen beim erneuten Senden.
* Setzt **FluentCommunity 2.13.0** voraus (23 Texte von 2.12.0 sind entfallen), dazu **FluentSMTP 2.4.5**, **FluentAuth 3.1.1** und wie 2.6.14 **FluentCRM 3.3.0**, läuft auch mit 3.3.1.

= 2.6.23 =
* FluentAuth 3.1.1: fünf neue Texte übersetzt, vor allem die Warnung vor einer PHP-Version, die eine kritische Sicherheitslücke haben kann. Ein entfallener Text ist aus dem Katalog entfernt.
* Setzt **FluentAuth 3.1.1** voraus, dazu wie 2.6.14 **FluentCRM 3.3.0**, läuft auch mit 3.3.1.

= 2.6.22 =
* FluentCRM: Der Datumswähler zeigt im Kopf wieder Wochentage statt Schlüsseln wie „el.datepicker.weeks.mo.“, ebenso die Monatsansicht. Die deutsche Datumsdarstellung des Plugins hatte die englischen Daten umgebogen, aus denen der Datumswähler seine Beschriftungen ableitet. Die Kürzel im Kopf sowie „Now“ und „OK“ bleiben englisch, weil FluentCRM dem Datumswähler keine deutschen Texte mitgibt; die Datumswerte selbst bleiben deutsch.
* Kataloge unverändert; setzt wie 2.6.14 **FluentCRM 3.3.0** voraus, läuft auch mit 3.3.1.

= 2.6.21 =
* FluentCommunity: Der Beitrittsknopf eines Forums heißt „Forum beitreten“ statt „Beitrittsanfrage stellen“ (Forenkopf, Beitragskarte, Foren-Verzeichnis, Paywall). In öffentlichen Foren tritt man damit sofort bei, eine Anfrage gibt es dort nicht. Die Anfrage bei privaten Foren heißt weiter „Beitrittsanfrage stellen“.
* Setzt wie 2.6.14 **FluentCRM 3.3.0** voraus, läuft auch mit 3.3.1.

= 2.6.20 =
* FluentCommunity: Öffentliche Foren beschreiben sich mit „Dieses Forum ist für alle sichtbar, auch ohne Anmeldung.“ Die bisherige Fassung behauptete, alle Angemeldeten sähen, wer im Forum ist; das legt aber jedes Forum selbst fest.
* Setzt wie 2.6.14 **FluentCRM 3.3.0** voraus, läuft auch mit 3.3.1.

= 2.6.19 =
* FluentCRM: Der Knopf über der Listen-Übersicht heißt „Liste anlegen“ statt „List anlegen“. FluentCRM schlägt den Typ dort klein geschrieben nach, seine Übersetzungstabelle kennt ihn nur groß; das Plugin ergänzt den fehlenden Schlüssel, ebenso für „Tag anlegen“.
* Kataloge unverändert; setzt wie 2.6.14 **FluentCRM 3.3.0** voraus, läuft auch mit 3.3.1.

= 2.6.18 =
* Codes in Mails werden auf dem Handy nicht mehr als Telefonnummer verlinkt: jetzt auch der Verifizierungscode der Registrierung in FluentCommunity und der 2FA-Code von FluentAuth in einer eigenen Mailvorlage. Jede Ziffer steht in einem eigenen Element, ein kopierter Code bleibt genau die Ziffern.
* Kataloge unverändert; setzt wie 2.6.14 **FluentCRM 3.3.0** voraus.

= 2.6.17 =
* FluentCRM: „Benutzerdefinierte Felder“ in den Einstellungen, im Kontaktprofil und in den E-Mail-Einstellungen ist auf Seiten ohne FluentCRM Pro wieder deutsch. FluentCRM 3.3.0 hat den Schlüssel dafür umbenannt, die Oberfläche fragt aber den alten ab; mit Pro fiel das nicht auf. Das Plugin ergänzt den fehlenden Schlüssel, solange FluentCRM ihn nicht selbst liefert.
* Setzt wie 2.6.14 **FluentCRM 3.3.0** voraus.

= 2.6.16 =
* FluentCRM: Der Bereich für SMS und WhatsApp heißt jetzt „Messaging“ statt „Nachrichten“, auch in Zusammensetzungen („Messaging-Modul aktivieren“, „Einstellungen > Messaging“). „Nachrichten“ war irreführend, denn E-Mails sind auch Nachrichten. Wo es um einzelne Nachrichten geht, etwa „WhatsApp-Nachrichten“ oder den Posteingang, bleibt es dabei.
* Setzt wie 2.6.14 **FluentCRM 3.3.0** voraus.

= 2.6.15 =
* Behoben: Nach einem Sprachwechsel innerhalb eines Seitenaufrufs (`switch_to_locale()`, etwa wenn WordPress eine Mail in der Sprache des Empfängers verschickt) standen FluentCRM und die anderen spät geladenen Plugins englisch da, wenn die neue Sprache eine andere deutsche Variante war, zum Beispiel „Deutsch (Sie)“. Der Ordner mit den Übersetzungen gilt jetzt für jede deutsche Sprache, nicht nur für die beim Start.
* FluentCRM, Sie-Fassung: drei Sätze mit falschem Pronomen korrigiert („Sie haben sich … abgemeldet“, „Warum melden Sie sich ab?“, „Danke, dass Sie sich für FluentCRM entschieden haben“).
* Setzt wie 2.6.14 **FluentCRM 3.3.0** voraus.

= 2.6.14 =
* FluentCRM 3.3.0 nachgezogen: 114 neue Einträge, vor allem der neue Integrationskatalog, die Bestellansicht für FluentCart im Kontaktprofil, Filter für benutzerdefinierte Unternehmensfelder, Tracking-Stufen je Kampagne und die Zuordnung von WordPress-Benutzern nur über bestätigte E-Mail-Adressen. Der Katalog ist wieder vollständig: 4.346 von 4.346 Einträgen, in Du und in Sie.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCRM 3.3.0** voraus. 39 Texte, die FluentCRM 3.2.6 noch abfragt, kennt der Katalog nicht mehr; auf einer Installation mit 3.2.6 stünden sie wieder englisch da. Erst FluentCRM aktualisieren, dann dieses Plugin.

= 2.6.13 =
* Die Update-Prüfung wird nur noch dort geladen, wo Updates angezeigt, geprüft oder eingespielt werden: im Backend (auch über admin-ajax), im WP-Cron und in WP-CLI. Im Frontend und in der REST-API hatte sie nichts zu tun und kostete trotzdem bei jedem Aufruf. Updates über die Plugin-Seite, die automatischen Hintergrund-Updates und `wp plugin update` funktionieren wie bisher. In der Werkzeugleiste, die angemeldete Administratoren im Frontend sehen, zählt ein verfügbares Update dieses Plugins nicht mehr mit; im Backend schon.
* An den Übersetzungen ändert sich nichts.

= 2.6.12 =
* FluentAuth 3.1.0 nachgezogen: 126 neue Einträge, vor allem der neue Bot-Schutz mit Cloudflare Turnstile, die Warnung bei veralteten PHP-Versionen und die Seite für den Anmeldelink.
* FluentSnippets 10.58 nachgezogen: 39 neue Einträge, vor allem zum Anlegen und Bearbeiten von Snippets über die REST-API.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentAuth 3.1.0** und **FluentSnippets 10.58** voraus. Mit den Vorversionen stünden 65 Texte wieder englisch da. Erst die beiden Plugins aktualisieren, dann dieses.

= 2.6.11 =
* Foren-Seiten: Die Ansicht „Unified“ heißt jetzt „Ganze Fläche“ statt „Lektion“, die Ansicht „Full Width“ „Ohne Kachel“ statt „Volle Breite“. Die breiteste Ansicht ist „Ganze Fläche“; „Ohne Kachel“ nimmt nur die Kachel weg und bleibt in der normalen Spalte.

= 2.6.10 =
* Analysen: „Contributing members“ heißt jetzt „Aktive Mitglieder“ statt „Beteiligte Mitglieder“, die Spalten in den Foren-Tabellen „Aktive“ und „Anteil aktiv“.

= 2.6.9 =
* Analysen: Der erste Kommentar unter einem Beitrag heißt jetzt „Kommentar“ statt „Antwort“, etwa „Beiträge mit Kommentar“ und „Zeit bis zum ersten Kommentar“, so wie der Feed-Filter „Ohne Kommentar“.
* Die Feed-Sortierung „Most Replied“ heißt jetzt „Meistkommentiert“.

= 2.6.8 =
* FluentCommunity 2.12.0, FluentCommunity Pro 2.12.0 und FluentMessaging 2.12.0 nachgezogen: 243 neue Einträge, vor allem der neue Bereich „Insights“, der hier „Analysen“ heißt.
* „Card“ heißt jetzt durchgehend „Kachel“ statt „Karte“, Meldungen über Beiträge und Kommentare heißen „Meldung“ statt „Bericht“, und gezählte Reaktionen heißen „Likes“.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCommunity 2.12.0** voraus. Auf einer Installation mit 2.11.0 stünden 38 Texte wieder englisch da, darunter die alten Analysen. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 2.6.7 =
* FluentAuth: Die drei Hinweis-Mails an die Verwaltung („Anmeldung erfolgreich“, „Anmeldung gesperrt“ und der Anmeldebericht) sind jetzt deutsch: Betreff, Einleitung und Beschriftungen. FluentAuth setzt diese Texte ohne Übersetzungsfunktion zusammen, deshalb erreicht sie kein Katalog; sie werden beim Versand ersetzt.
* Anmeldemethode und Benutzerrolle stehen dort nicht mehr als Bezeichner („two_factor_email“, „administrator“), sondern lesbar („Code per E-Mail“, „Administrator“).

= 2.6.6 =
* „Clone“ heißt jetzt auch „Duplizieren“. FluentCRM benutzt zwei englische Wörter für dieselbe Sache – „Duplicate“ im Listenmenü von Kampagnen, Vorlagen, Sequenzen und Segmenten, „Clone“ im Blockmenü des Automations-Editors. Im Deutschen steht dafür ein Wort.
* Die Bestätigungen dazu sagen einheitlich „dupliziert“, und der Titel einer Kopie heißt „[Duplikat] …“ statt „[Kopie] …“. Bei Automationen bleibt „[Kopie] …“, weil der Hersteller dort ein anderes Wort verwendet.

= 2.6.5 =
* FluentCRM 3.2.6 nachgezogen. Diese Fassung hat die englischen Texte flächendeckend umformuliert: 1.576 Zeichenketten sind neu, 2.215 entfallen. Der Katalog ist vollständig: 4.271 von 4.271 Einträgen, in Du und in Sie.
* **Wichtig beim Einspielen:** Diese Fassung setzt **FluentCRM 3.2.6** voraus. Auf einer Installation mit 3.2.5 stünden rund 2.190 Texte wieder englisch da, weil ein Katalog immer über den Wortlaut nachschlägt. Erst FluentCRM aktualisieren, dann dieses Plugin.
* FluentSMTP: „Nutzer“ heißt jetzt „Anwender“, wo die Anwender des Plugins gemeint sind und nicht Konten oder Mitglieder.

= 2.5.0 =
* Neu: FluentCRM. 4.784 Zeichenketten für die kostenlose Fassung, in Du und in Sie. Für FluentCRM Pro bleibt es beim eigenen Plugin.
* Der Katalog wird erst gelesen, wenn der erste Text daraus gebraucht wird. Auf einer Seite ohne FluentCRM kostet er nichts.
* Einheitliche Namen für die Farbschemata: „Ozeanblau“ in einem Wort wie „Himmelblau“, „Smaragd“ statt „Smaragd-Essenz“, und der Zusatz der dunklen Fassungen durchgehend klein – „(dunkel)“.

= 2.4.0 =
* Neu: Fehlt der Katalog zur Sprache der Seite, wird jetzt die Du-Fassung geladen, statt dass der Text englisch bleibt. Das betrifft vor allem Seiten auf „Deutsch (Sie)“ – dort waren bisher alle Übersetzungen englisch, die es nur in der Du-Form gibt.
* Dieselbe Reihenfolge gilt überall: erzwungene Anrede, sonst die Sprache der Seite, sonst die Du-Fassung.
* Der Rückfall greift auch dort, wo Loco Translate mitläuft. Eine Fassung, die in Loco gepflegt ist, behält weiterhin Vorrang – eingegriffen wird nur, wo gar keine Datei liegt.

= 2.3.1 =
* Behoben: Die Plugin-Seite im Backend lief in einen kritischen Fehler. Der Hinweis, welche Kataloge greifen, rief eine Funktion aus 1.x auf, die es seit 2.0.0 nicht mehr gibt. Betroffen war allein die Übersicht unter „Plugins“ – Übersetzung, Portal und Frontend haben durchgehend funktioniert.
* Der Hinweis zählt jetzt die tatsächlich wirksamen Übersetzungen auf und berücksichtigt dabei die erzwungene Anrede.

= 2.3.0 =
* Anrede je Plugin erzwingbar: „wie die Seite“ (Vorgabe), „immer Du“ oder „immer Sie“. Eine Seite in der Du-Form kann so für ein einzelnes Plugin die Sie-Fassung zeigen.
* Wählbar nur dort, wo beide Fassungen vorliegen – zurzeit FluentSMTP und FluentSnippets. Fehlt die gewünschte Fassung, gilt wieder die Anrede der Seite, statt dass der Text englisch wird.

= 2.2.1 =
* Klarere Beschriftungen in der Auswahl: „Deutsche Übersetzung aktiv“, „Fremde Übersetzung (WordPress, Plugin)“ und „Keine Übersetzung zulassen“. Die Statusspalte spricht jetzt dieselbe Sprache.

= 2.2.0 =
* Die Kataloge für FluentAuth, FluentSMTP und FluentSnippets werden erst gelesen, wenn der erste Text daraus gebraucht wird. Auf einer Seite, die keinen davon anzeigt, bleiben sie ungelesen – das sind 339 KB, die bisher jeder Aufruf mitgeschleppt hat.
* Die übrigen fünf Kataloge laden weiterhin voraus. Bei ihnen füllt das Sprachpaket von wordpress.org Lücken auf, und das verlangt eine feste Reihenfolge.

= 2.1.0 =
* Einstellungsseite: eine Zeile je Übersetzung mit den drei Zuständen, dazu Status und Anrede. Unter Einstellungen → PC’L Übersetzungen.
* Ist ein Plugin nicht installiert, steht seine Zeile grau da – die Einstellung bleibt aber erhalten und greift wieder, sobald das Plugin da ist.
* Die Einstellungsseite gehört jetzt dem Plugin statt der FluentCommunity-Zusatzdatei. Ohne FluentCommunity gab es bis 2.0.0 gar keine.

= 2.0.0 =
* Zusammenführung: Dieses Plugin bringt jetzt auch die Übersetzungen für FluentAuth, FluentSMTP und FluentSnippets mit. Die drei bisherigen Einzel-Plugins werden beim Aktivieren deaktiviert und können gelöscht werden.
* Jede Übersetzung schaltet sich selbst ein, sobald das zugehörige Plugin installiert ist, und lässt sich einzeln abschalten oder ganz auf Englisch stellen.
* Was ein Katalog nicht kann – Datumsformate, die Fußzeile der Anmeldecode-Mails, relative Zeitangaben – wird nur noch geladen, wenn das zugehörige Plugin da ist.
* Beim Sprachwechsel werden die Kataloge jetzt auch für FluentCommunity neu geladen. Das fehlte bis 1.7.1 und betraf E-Mails an Empfänger mit abweichender Sprache.

= 1.7.1 =
* Hinweis in der Verwaltung und in der Plugin-Liste, wenn das Plugin aus dem Quellcode-Archiv statt aus den Releases installiert wurde und die gebauten Kataloge deshalb fehlen.

= 1.7.0 =
* Angepasst an FluentCommunity und FluentCommunity Pro 2.11.0: 115 neue Zeichenketten. Das neue Quiz-Modul (Fragetypen, Lückentext, Zuordnung, Reihenfolge, Quiz-Aufbau) und das Menü je Forum (Hauptmenü, weitere Links, Platzierung).
* Auf FluentCommunity 2.10.01 erscheinen drei Zeichenketten des Forenchats englisch, die der Hersteller in 2.11.0 ersetzt hat. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 1.6.1 =
* CRM-Profil in der Seitenleiste eines Mitgliedsprofils: Die Überschrift „Tags“ heißt wieder „Tags“ statt „Schlagwörter“, so wie in FluentCRM selbst.

= 1.6.0 =
* Das Plugin hält keine fremden Textdomains mehr auf Englisch. Bis 1.5.3 unterband es die deutschen Übersetzungen von FluentCRM, FluentCRM Pro und FluentSnippets; die Funktion `pcl_fluent_de_blocked_domains()` und der Filter `pcl_fluent_de/blocked_domains` entfallen.
* Wer FluentCRM oder FluentSnippets weiter englisch haben will, braucht dafür jetzt einen eigenen Filter (Beispiel im README). Sonst zeigt FluentCRM nach diesem Update die deutsche Fassung, die es selbst mitbringt.

= 1.5.3 =
* Block-Editor: Die Reiterüberschrift heißt jetzt „Foren-Seite“, „Lektion“ und „Sperrbildschirm“ statt „Space Page“, „Lesson“ und „Lockscreen“. FluentCommunity gibt sie als festen englischen Text aus.
* Block-Editor: „Kommentare aktivieren“ in der Seitenleiste einer Foren-Seite war englisch, weil der Schlüssel in der Textliste des Editors fehlt.
* Die Ansicht „Unified“ für Foren-Seiten heißt jetzt „Lektion“.

= 1.5.2 =
* Angepasst an FluentCommunity und FluentCommunity Pro 2.10.01: 136 neue Zeichenketten, vor allem die neuen Seiten innerhalb eines Forums.
* Auf FluentCommunity 2.9.1 erscheinen drei Zeichenketten englisch, die der Hersteller in 2.10.01 ersetzt hat. Erst FluentCommunity aktualisieren, dann dieses Plugin.

= 1.5.1 =
* In der Plugin-Liste steht jetzt „Einstellungen“ neben „Deaktivieren“.

= 1.5.0 =
* Das Plugin meldet Updates jetzt selbst und holt sie von GitHub.
* Übersetzungen unverändert.

= 1.4.3 =
* Erste öffentliche Fassung, angepasst an FluentCommunity 2.9.1.
