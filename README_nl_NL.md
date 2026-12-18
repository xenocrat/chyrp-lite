## Lees dit document in andere talen

[English](README.md), [Deutsch](README_de_DE.md), [Italiano](README_it_IT.md), [한국인](README_ko_KR.md), [Nederlands](README_nl_NL.md), [Polski](README_pl_PL.md), [简体中文](README_zh_CN.md).

## Wat kan Chyrp Lite voor me doen?

Chyrp Lite maakt het mogelijk een blog te hosten op je eigen webserver met zo weinig mogelijk gedoe. Je kunt een traditionele blog bijhouden of een Tumbleblog of je kunt diverse ingebouwde aanpassingen doen en een breed platform bouwen met blogfunctionaliteiten als aanvulling. Je krijgt 6 mooie themas en een gebruikersvriendelijke administratie-sectie, allemaal zeer goed te gebruiken op een scala van apparaten, dankzij de kracht van responsieve HTML5. Semantische code en uitgebreide ARIA toewijzingen, zorgen ervoor dat je blog ook zeer goed toegankelijk is voor mensen die hulptechnologieën gebruiken.

Met een flexibel system van feathers en pagina's, kun je je website precies zó maken zoals je hem hebben wilt. Feathers maken verschillende types van blog-inhoud mogelijk - je kunt ook je blog minimalistisch en puur inhoudelijk houden, of je maakt er een multimedia-spektakel van. Pagina's staan je toe om artikelen te schrijven naast je reguliere blogposts - dat kunnen eenvoudige naast elkaar staande pagina's zijn of een hiërarchische veelvoudige paginastructuur, optioneel inclusief een Homepagina die je bezoekers te zien krijgen wanneer ze voor het eerst op je website aanlanden.


## Wat zijn de belangrijkste kenmerken?

### Centrale programma:
* Eenvoudig te installeren, makkelijk te onderhouden, uitbreidbaar vanuit het ontwerp.
* Gebouwd met responsieve en toegankelijke W3C HTML5 broncode.
* Universele ondersteuning voor platte tekst, Markdown, of HTML-markup.
* Personaliseer je blog met behulp van krachtige extensies.
* Thema ontwikkeling is eenvoudig met de Twig template-motor.
* Beheer gebruikers en bezoekers met een uitgebreid rechten-model.

### Feathers:
* Tekst: schrijf tekstuele blogposts.
* Foto: upload een afbeelding.
* Quote: maak een quotatie.
* Link: link naar een andere website.
* Video: upload een video bestand.
* Audio: upload een audio bestand.
* Uploader: upload meerdere bestanden tegelijk.

### Modules:
* Benoembaar: registreer webmentions van blogs die linken naar de jouwe.
* Cacher: cache je blogs voor een lagere serverbelasting.
* Cascade: AJAX-powered oneindig scrollen voor je blog.
* Categoriseer: wijs je blogposts toe aan een categorie.
* Eenvoudig insluiten: de eenvoudigste manier om inhoud in uw blog in te sluiten.
* Inhoudsbeveiligingsbeleid: Voegt een strikte CSP kop toe aan de blog.
* Inject: Voeg inhoud in met behulp van triggers en filters.
* Lees Meer: breek lange blogposts af op je voorpagina.
* Lightbox: in-pagina afbeeldingsviewer met beschermingsoptie.
* MAPTCHA: gebruik eenvoudige rekensommen om spam te voorkomen.
* Markeerder: syntax markering voor je code-knipsels.
* MathJax: een JavaScript weergave-machine voor Wiskundige inhoud.
* Melding: Stuur meldingen na evenementen.
* Post Views: een teller die de aantallen keren dat je blogposts gelezen zijn weergeeft.
* Reacties: een uitgebreid reactiesysteem voor je blog.
* Rechten: bepaal toewijzing en kopijrechten voor je creaties.
* Sitemap: indexeer je blog voor zoekmachines.
* Tagginator: gebruik meerdere zoektags voor je blogposts.
* Vind-ik-leuks: sta je bezoekers toe om hun waardering te tonen.
* Wachtwoord-beveiliging: Belemmert wachtwoordaanvallen op gebruikersaccounts.

## Benodigdheden

* [PHP 8.1+](https://www.php.net/supported-versions.php) met standaard extensies (Session, JSON, Ctype, Filter, libxml, SimpleXML)
* [Multibyte String](https://www.php.net/manual/en/book.mbstring.php)
* [PDO](https://www.php.net/manual/en/book.pdo.php)
* [cURL](https://www.php.net/manual/en/book.curl.php)
* MySQL 5.7+
* SQLite 3+
* PostgreSQL 10+

## Installatie

Je kunt Chyrp Lite in drie stappen installeren:

1. Wanneer je MySQL gebruikt, maak dan een database aan met gebruiker en wachtwoord.
2. Download de [laatste versie](https://github.com/xenocrat/chyrp-lite/releases), decomprimeer het bestand, en upload alles naar je webserver.
3. Doorloop het installatieproces door [install.php](install.php) te bezoeken in je webbrowser.

## Upgraden

Je kunt Chyrp Lite in 6 stappen upgraden:

1. __Backup je database voordat je begint!__
2. Download de laatste versie van Chyrp Lite.
3. Verplaats je _uploads_ map en _includes/config.json.php_ naar een veilige plek.
4. Overschrijf je huidige versie met de nieuwe.
5. Herstel je _uploads_ map en _includes/config.json.php_.
6. Doorloop het upgrade-proces door [upgrade.php](upgrade.php) in je webbrowser te bezoeken.

## Security

### HTML in berichten en pagina's

Chyrp Lite is zo ontworpen dat auteurs berichten en pagina's kunnen maken met geldige HTML. Dit betekent dat de door auteurs gemaakte content ook JavaScript en CSS-stijlen kan bevatten. Dit geeft auteurs maximale vrijheid, maar brengt wel een beveiligingsrisico met zich mee als de blogbeheerder onbetrouwbare gebruikers toestaat berichten en pagina's te maken. Als u onbetrouwbare gebruikers wilt toestaan berichten en pagina's te maken, moet u de module __Inhoudsbeveiligingsbeleid__ inschakelen om een strikt [Content Security Policy](https://w3c.github.io/webappsec-csp/) toe te passen dat onveilige inline JavaScript en CSS blokkeert.

### Server-Side Request Forgery (SSRF)

Chyrp Lite gebruikt [`filter_var`](https://www.php.net/manual/en/function.filter-var.php) om IP-adressen te categoriseren als "veilig" of "onveilig" met behulp van `FILTER_VALIDATE_IP` en de volgende vlaggen:

- `FILTER_FLAG_NO_RES_RANGE`
- `FILTER_FLAG_NO_PRIV_RANGE`
- `FILTER_FLAG_GLOBAL_RANGE`

Externe verbindingen met "onveilige" IP-adressen worden geweigerd of verbroken voordat er gegevens worden verzonden; dit biedt echter slechts gedeeltelijke bescherming tegen [Server-Side Request Forgery](https://owasp.org/www-community/attacks/Server_Side_Request_Forgery)-aanvallen. Volledige SSRF-bescherming is in een omgeving als Chyrp Lite – waarin externe verbindingen met door de gebruiker gedefinieerde eindpunten mogelijk moeten zijn – redelijkerwijs niet te realiseren op applicatieniveau. **Het bieden van volledige SSRF-bescherming valt buiten de scope van dit project.** Als blootstelling aan SSRF een risico vormt in uw implementatieomgeving, dient u firewallregels te configureren die uitgaande verbindingen naar IP-bereiken in de speciale IANA-registers voor [IPv4] en [IPv6] voorkomen.

[IPv4]: https://www.iana.org/assignments/iana-ipv4-special-registry
[IPv6]: https://www.iana.org/assignments/iana-ipv6-special-registry

### Rechten gelijkwaardig aan die van een beheerder

Sommige rechten moeten met grote zorg aan gebruikersgroepen worden toegewezen, omdat ze toegang bieden tot gevoelige gegevens, het vervalsen van inhoud mogelijk maken of kunnen leiden tot een verhoging van toegangsrechten (privilege escalation). De volgende rechten kunnen worden beschouwd als gelijkwaardig aan die van een beheerder:

* __Wijzig instellingen__
* __Wijzig groepen__
* __Importeer content__
* __Exporteer content__

### Bestanden die toegankelijk zijn voor bezoekers

Na installatie zijn deze bestanden toegankelijk voor bezoekers:

* _LICENSE.md_
* _README.md_
* _README_de_DE.md_
* _README_it_IT.md_
* _README_ko_KR.md_
* _README_nl_NL.md_
* _README_zh_CN.md_
* _SECURITY.md_
* _install.php_
* _themes/&hellip;/*.twig_
* _tools/*_
* _upgrade.php_

Er staan geen geheimen in, maar u wilt de toegang misschien beperken.

## Documentatie

De Chyrp Lite [wiki](https://chyrplite.net/wiki/) heeft uitgebreide documentatie voor gebruikers en ontwikkelaars.

## Makers

Chyrp Lite was gebouwd door de volgende mensen:

* Lite Ontwikkelaar: Daniel Pimley
* Chyrp Ontwikkelaar: Arian Xhezairi
* Project Oprichter: Alex Suraci
* Diverse moduleschrijvers en bijdragers.

## Licenties

Chyrp Lite is Copyright 2008-2027 Alex Suraci, Arian Xhezairi, Daniel Pimley, en andere bijdragers,
gedistribueerd onder de [BSD licentie](https://raw.githubusercontent.com/xenocrat/chyrp-lite/master/LICENSE.md).
Zie alsjeblieft de [licentie](licenses) map voor de volledige tekst betrekking hebbende op alle software packages gedistribueerd met Chyrp Lite.
