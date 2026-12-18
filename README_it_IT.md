## Leggi questo documento in altre lingue

[English](README.md), [Deutsch](README_de_DE.md), [Italiano](README_it_IT.md), [한국인](README_ko_KR.md), [Nederlands](README_nl_NL.md), [Polski](README_pl_PL.md), [简体中文](README_zh_CN.md).

## Cosa Chyrp Lite può fare per me?

Chyrp Lite rende possibile ospitare un blog sul tuo server con il minimo fastidio. Puoi avere
un blog tradizionale, tumbleblog, o puoi aggiungere una miriade di caratterizzazioni personali
e costruire una piattaforma web adatta alla pubblicazione con in più le catteristiche di un blog.
Puoi avere sei differenti tipi di temi e una console facile da amministrare, tutto facilmente
navigabile su una vasta gamma di dispositivi grazie al Responsive HTML5. Semantic Markup e un
comprensivo modo di etichettatura tramite ARIA rende il tuo blog accessibile agli utenti che usano
tecnologie assistive.

Con un sistem flessibile di Feathers e pagine puoi rendere il tuo website come più desideri.
Le Feathers abilitano differenti tipi di contenuti blog - puoi limitarti al solo testo, o puoi
ricreare un'intero universo multimediale. Le pagine ti consentono di pubblicare articoli separati
dal contenuto del tuo blog - si tratti di un semplice citazione o di una gerarchia di più pagine,
con in più la possibilità di includere una homepage che i tuoi utenti potranno vedere non appena
giunti sul tuo sito.

## Quali sono le caratteristiche fondamentali?

### Fondamenta:
* Facile da installare, semplice da gestire ed estendibile per design.
* Costruito con un Responsive ed accessibile HTML5 convalidato da W3C.
* Supporto universale per il testo, Markdown, o HTML.
* Rende possibile personalizzare il tuo blog usando delle efficienti estensioni.
* Semplice sviluppo dei temi tramite i template provvisti da Twig.
* Gestisce gli utenti e visitatori con un comprensivo modello di provileggi.

### Feathers:

* Testo: permette di scrivere post in testo.
* Foto: carica una immagine.
* Citazione: aggiunger euna citazione.
* Link: Link ad un altro sito web.
* Video: carica un file video.
* Audio: Carica un file audio.
* Caricamento dati: Carica file multipli.

### Moduli:
* Cacher: Cache delle pagine web, riduce il carico del server.
* Cascata: Aggiunge lo scorrimento infinito supportato da AJAX al tuo blog.
* Categorizzazione: Categorizza i tuoi post.
* Commenti: Aggiunge funzionalità di commento ai tuoi post.
* Continua a leggere: Estrae lunghi post dall'indice del blog.
* Diritti di copyright: Aggiunge l'attribuzione dei diritti di proprietà intellettuale.
* Facile Embed: Il modo più semplice per incorporare contenuti nel tuo blog.
* Highlighter: Aggiunge la colorazione della sintassi concatenata.
* Inject: Utilizzare trigger e filtri per l'inserimento dei contenuti.
* Like: Consenti agli utenti di aggiungere "like" a un post.
* MAPTCHA: Usa semplici operazioni di matematica per prevenire lo spam.
* MathJax: Un motore di visualizzazione JavaScript per la matematica.
* Mentionable: Registra gli avvisi dei blog che si collegano al tuo.
* Notifica: Invia notifiche dopo gli eventi.
* Politica di Sicurezza dei Contenuti: Aggiunge un'intestazione rigorosa CSP al blog.
* Protezione con password: Impedisce gli attacchi con password agli account utente.
* Sitemap: Indicizza il tuo blog per motori di ricerca.
* Tagginator: Aggiunge la funzionalità per taggare i post.
* Tavolo luminoso: Visione delle immagini con gestione dei diritti.
* Visualizzazioni dei post: Contatore per la visualizzazione dei tuoi post.

## Requisiti

* [PHP 8.1+](https://www.php.net/supported-versions.php) con estensioni predefinite (Session, JSON, Ctype, Filter, libxml, SimpleXML)
* [Multibyte String](https://www.php.net/manual/en/book.mbstring.php)
* [PDO](https://www.php.net/manual/en/book.pdo.php)
* [cURL](https://www.php.net/manual/en/book.curl.php)
* MySQL 5.7+
* SQLite 3+
* PostgreSQL 10+

## Installazione

Puoi installare Chyrp Lite in tre semplici passaggi:

1. Se usi MySQL, crea un database MySQL con username e password.
2. Scarica [latest release](https://github.com/xenocrat/chyrp-lite/releases), unzip e carica sul sito del tuo server.
3. Dai inizio al processo di installazione visitando [install.php](install.php) sul tuo web browser.

## Aggiornamenti

Puoi aggiornare Chyrp Lyte in sei passaggi:

1. __Fai un backup completo prima di procedere con l'aggiornamento!__
2. Scarica l'ultima versione di Chyrp Lite.
3. Sposta le tue cartelle _uploads_ e il file _includes/config.json.php_ in un luogo sicuro.
4. Sovrascrivi la tua versione corrente con la nuova.
5. Ripristina la tua cartella _uploads_ e il file _includes/config.json.php_.
6. Esegui il processo di aggiornamento visitando [upgrade.php](upgrade.php) sul tuo web browser.

## Security

### Codice HTML nei post e nelle pagine

Per impostazione predefinita, Chyrp Lite consente agli autori di creare post e pagine contenenti codice HTML valido, il che significa che i contenuti creati possono includere anche JavaScript e CSS. Questo offre la massima libertà agli autori, ma comporta un rischio per la sicurezza se l'amministratore del blog consente a utenti non attendibili di creare post e pagine. Se si desidera consentire a utenti non attendibili di creare post e pagine, è necessario abilitare il modulo __Politica di Sicurezza dei Contenuti__ per applicare una solida [Content Security Policy](https://w3c.github.io/webappsec-csp/) che impedisca l'utilizzo di JavaScript e CSS inline non sicuri.

### Server-Side Request Forgery (SSRF)

Chyrp Lite utilizza [`filter_var`](https://www.php.net/manual/en/function.filter-var.php) per classificare gli indirizzi IP come "sicuri" o "non sicuri" tramite `FILTER_VALIDATE_IP` e i seguenti flag:

- `FILTER_FLAG_NO_RES_RANGE`
- `FILTER_FLAG_NO_PRIV_RANGE`
- `FILTER_FLAG_GLOBAL_RANGE`

Le connessioni remote verso indirizzi IP "non sicuri" vengono rifiutate o interrotte prima dell'invio di qualsiasi dato, offrendo una protezione parziale contro gli attacchi di tipo [Server-Side Request Forgery](https://owasp.org/www-community/attacks/Server_Side_Request_Forgery). In un ambiente come Chyrp Lite, che deve consentire connessioni remote verso endpoint definiti dall'utente, non è ragionevolmente possibile garantire una protezione completa contro l'SSRF a livello applicativo. **La fornitura di una protezione completa contro l'SSRF è considerata fuori dall'ambito di questo progetto.** Se l'esposizione a SSRF rappresenta una preoccupazione nel tuo ambiente di distribuzione, dovresti configurare regole firewall che impediscano le connessioni in uscita verso intervalli di indirizzi IP inclusi nei registri speciali IANA [IPv4] e [IPv6].

[IPv4]: https://www.iana.org/assignments/iana-ipv4-special-registry
[IPv6]: https://www.iana.org/assignments/iana-ipv6-special-registry

### Autorizzazioni equivalenti a quelle di amministratore

Alcune autorizzazioni devono essere assegnate ai gruppi di utenti con estrema cautela, poiché consentono l'accesso a dati sensibili, la contraffazione di contenuti o l'elevazione dei privilegi. Le seguenti autorizzazioni sono da considerarsi equivalenti a quelle di amministratore:

* __Modifica impostazioni__
* __Modifica gruppi__
* __Importa contenuto__
* __Esporta contenuto__

### File accessibili ai visitatori

Dopo l'installazione, questi file sono accessibili ai visitatori:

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

Non contengono segreti, ma potresti voler limitare l'accesso.

## Documentazione

Chyrp Lite [wiki](https://chyrplite.net/wiki/) ha una comprensiva documentazione per utenti e Developers.

## Autori

Chyrp Lite è stato creato dalle seguenti persone:

* Lite Developer: Daniel Pimley
* Chyrp Developer: Arian Xhezairi
* Fondatore del Progetto: Alex Suraci
* Autori dei moduli e altri collaboratori.

## Licenses

Chyrp Lite is Copyright 2008-2027 Alex Suraci, Arian Xhezairi, Daniel Pimley, and other contributors,
distributed under the [BSD license](https://raw.githubusercontent.com/xenocrat/chyrp-lite/master/LICENSE.md).
Please see the [licenses](licenses) directory for the full license text of all software packages distributed with Chyrp Lite.
