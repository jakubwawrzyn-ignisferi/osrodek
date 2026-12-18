# Strona MOS Różanystok

Strona Salezjańskiego Domu Młodzieżowego w Różanymstoku.

- **Strona** - Astro, budowana do statycznych plików HTML/CSS/JS (bez Node.js na serwerze).
- **Treści** - WordPress używany wyłącznie jako panel do edycji (strony, aktualności, zdjęcia, pliki).
  Strona pobiera je przez REST API **podczas budowania**, nie przy każdym wejściu odwiedzającego.

| Co | Gdzie |
|---|---|
| Strona | https://mos.tiu.pl/ -> `public_html/` na hostingu |
| Panel WordPressa | https://mos.tiu.pl/cms/wp-admin -> `public_html/cms/` |
| Baza danych WordPressa | MySQL na hostingu (dane tylko w `public_html/cms/wp-config.php`) |

`mos.tiu.pl` to adres tymczasowy. Docelowa domena: `mosrozanystok.pl` (patrz "Zmiana domeny").

## Dla redaktorów - jak opublikować zmiany na stronie

1. Zaloguj się do panelu WordPressa: https://mos.tiu.pl/cms/wp-admin
2. Zmień tekst, dodaj wpis albo zdjęcie i **opublikuj** (albo zaktualizuj) wpis lub stronę.
3. Kliknij **"Aktualizuj stronę"** na górnym czarnym pasku albo w kafelku "Aktualizacja strony"
   w Kokpicie.
4. Po około 5-6 minutach zmiana jest widoczna na stronie.

**Dlaczego trzeba klikać przycisk?** Strona nie jest wyświetlana na żywo z WordPressa. To gotowe,
zapisane strony - coś w rodzaju "zdjęcia" treści z WordPressa z chwili ostatniej aktualizacji.
Dzięki temu jest szybka i bezpieczna, ale każda zmiana wymaga nowego "zdjęcia". Przycisk robi je
w trzech krokach: pobiera treści i buduje stronę od nowa, wysyła ją na serwer, a na koniec
sprawdza, czy każdy plik dotarł w całości.

Warto wiedzieć:

- **Sama zmiana w WordPressie niczego nie zmienia na stronie** - dopiero kliknięcie przycisku.
  Można zrobić kilka zmian i kliknąć raz na końcu.
- **Przycisk "Podgląd" w WordPressie nie pokazuje strony** - publiczna część WordPressa jest
  wyłączona i przekierowuje na stronę główną. Wygląd wpisu widać dopiero po publikacji
  i aktualizacji strony.
- **Na stronę trafiają tylko opublikowane treści.** Szkic się nie pojawi. Wpis zaplanowany na
  później pojawi się dopiero przy pierwszej aktualizacji po dacie publikacji - strona sama się
  nie odświeża.
- **Nowe zdjęcie** we wpisie też wymaga kliknięcia przycisku, żeby pojawiło się na stronie.
- **Stan aktualizacji** widać w kafelku "Aktualizacja strony" w Kokpicie: trwa, udała się albo
  błąd. Przy błędzie zwykle wystarczy kliknąć jeszcze raz. Jeśli błąd się powtarza, zgłoś to
  osobie, która opiekuje się stroną.
- **Wielokrotne klikanie niczego nie psuje** - kolejna aktualizacja czeka, aż skończy się
  poprzednia.
- **Usunięty wpis albo zmieniony adres strony:** zniknie z list i menu, ale stara podstrona nadal
  będzie dostępna pod starym adresem. Zgłoś to osobie, która opiekuje się stroną - usuwa się ją
  ręcznie na serwerze (punkt 6 w "Ręcznie przez WinSCP").
- **Nie widzisz zmiany?** Sprawdź w Kokpicie, czy aktualizacja się zakończyła, a potem odśwież
  stronę klawiszami **Ctrl+F5** albo otwórz ją w oknie prywatnym (przeglądarka mogła pokazać
  starą wersję z pamięci).
- Przycisk aktualizuje **treści**. Zmiany wyglądu i układu strony (kod) wprowadza osoba, która
  opiekuje się stroną.

## Ważne zasady

- **Zdjęcia i pliki nie są kopiowane do strony.** Strona wyświetla je bezpośrednio z
  `https://mos.tiu.pl/cms/wp-content/uploads/...`. WordPress musi działać, żeby były widoczne.
- **Budowanie zawsze na produkcyjnym WordPressie** (`WP_URL=https://mos.tiu.pl/cms`). Build na
  lokalnym WP dałby stronę z obrazkami wskazującymi na `osrodek.local`, niewidocznymi dla nikogo.
- **Zmiana treści w WP nie pojawia się na stronie sama.** Trzeba przebudować stronę i wgrać ją
  na serwer (patrz "Aktualizacja strony").
- Linki do innych podstron wpisuj w edytorze WP jako ścieżki strony, np. `/rekrutacja`, a nie pełne
  adresy WordPressa (`.../cms/...`). Ukośnik na końcu (`/rekrutacja/`) dopisuje się sam przy budowaniu.
- Adresy podstron są po polsku: `/o-nas/`, `/kontakt/`, `/galeria/`, `/aktualnosci/`. Stare
  angielskie (`/about-us`, `/contact`, `/gallery`, `/news/...`) przekierowuje `public/.htaccess`.
- Strony prawne (Polityka prywatności, Ochrona danych (RODO), Deklaracja dostępności) powstają
  i pojawiają się w stopce oraz na `/dokumenty/` dopiero, gdy w WP istnieje opublikowana strona
  o slugu `polityka-prywatnosci`, `ochrona-danych` lub `deklaracja-dostepnosci` z treścią.
  Wystarczy ją utworzyć i przebudować serwis. Lista: `legalPages` w `src/data/site.js`.
- Część treści jest w kodzie, nie w WP: kafelki (`src/data/sections.js`), dane kontaktowe
  i dokumenty (`src/data/site.js`), rekrutacja i metody pracy (`src/data/content.js`).
- Hasła nie trafiają do repozytorium. Frontend nie potrzebuje żadnych haseł do WordPressa.

## Praca lokalna

Wymagany Node.js 22.23.4 lub nowszy.

```sh
npm install
cp .env.example .env    # i uzupełnij wartości (opis w pliku)
npm run dev             # podgląd na http://localhost:4321
```

W trybie `dev` błędy połączenia z WP są tylko ostrzeżeniem (strona pokazuje treść zastępczą).
Przy `npm run build` błąd połączenia **przerywa budowanie** - to celowe, żeby awaria WP nie
skończyła się wgraniem pustej strony.

### Zmienne w `.env`

| Zmienna | Wartość produkcyjna | Znaczenie |
|---|---|---|
| `WP_URL` | `https://mos.tiu.pl/cms` | skąd pobierać treści |
| `SITE_URL` | `https://mos.tiu.pl` | adres strony: mapa strony, canonical, podgląd linków |
| `NOINDEX` | `true` (adres tymczasowy) | `true` = strona nie trafia do Google |

## Aktualizacja strony (po zmianach w WP lub w kodzie)

### Automatycznie - przycisk w WordPressie

W panelu WP kliknij **"Aktualizuj stronę"** na górnym pasku albo w kafelku "Aktualizacja
strony" w Kokpicie. GitHub buduje stronę z aktualnymi treściami i wgrywa ją na serwer
([.github/workflows/deploy.yml](.github/workflows/deploy.yml)). Trwa to kilka minut. Stan
ostatniej aktualizacji widać w Kokpicie, a szczegóły w GitHub -> Actions.

- Budowanie zawsze używa kodu z gałęzi `main`. Zmiany w kodzie trafiają na stronę dopiero
  po scaleniu ich z `main` i kliknięciu przycisku (albo GitHub -> Actions -> "Aktualizuj
  stronę" -> **Run workflow**).
- Automat tylko dodaje i nadpisuje pliki, niczego nie usuwa. Przed wgraniem sprawdza, czy
  w katalogu docelowym jest `cms`, więc nie wgra strony w złe miejsce. Stare foldery po
  usuniętych wpisach usuwa się ręcznie (punkt 6 niżej).
- Gdy WordPress nie odpowiada, budowanie się przerywa i na serwerze nic się nie zmienia.
- Po wgraniu automat pobiera każdy plik ze strony i porównuje rozmiar ze zbudowanym. Czerwony
  wynik z błędami "na serwerze ... powinno być ..." oznacza niepełne wgranie - wystarczy
  uruchomić aktualizację ponownie.
- Konfiguracja: "Automat aktualizacji - konfiguracja" niżej.

### Ręcznie przez WinSCP (zapasowo)

> **Nie używaj w WinSCP polecenia "Synchronizuj" z usuwaniem plików.** WordPress leży w
> `public_html/cms/`, a folderu `cms` nie ma w `dist`, więc synchronizacja oznacza go do
> usunięcia. Maska wykluczeń okazała się zawodna (sprawdzone w praktyce). Usunięcie `cms`
> to utrata WordPressa ze wszystkimi zdjęciami.

1. `npm run build` - wynik w folderze `dist/`.
2. Opcjonalnie `npm run preview` i sprawdzenie na http://localhost:4321.
3. WinSCP (protokół **SFTP**, port 22) -> lewy panel: `D:\Projekty\osrodek\dist`,
   prawy panel: `public_html`.
4. W lewym panelu włącz pokazywanie ukrytych plików (**Ctrl+Alt+H**), żeby skopiował się
   też `.htaccess`.
5. Zaznacz wszystko w lewym panelu (**Ctrl+A**), przeciągnij do prawego i przy pytaniu
   o nadpisanie wybierz **"Tak dla wszystkich"**. Kopiowanie tylko dodaje i zastępuje
   pliki - niczego nie usuwa, więc `cms` jest bezpieczny.
6. **Tylko jeśli w WP usunięto wpis albo stronę albo zmieniono jej adres (slug):** usuń na
   serwerze ręcznie jej stary folder, np. `public_html/aktualnosci/stary-adres-wpisu/`. Nazwy
   folderów to adresy podstron. Bez tego stara wersja nadal będzie dostępna pod starym
   adresem (choć zniknie z list i menu). Nigdy nie usuwaj `cms`.
7. Sprawdź stronę w przeglądarce (najlepiej w oknie prywatnym).

## WordPress na serwerze

- `public_html/cms/wp-config.php` - dane bazy, klucze, ustawienia bezpieczeństwa. **Tylko na
  serwerze, nigdy w repozytorium.**
- `public_html/cms/.htaccess` - tworzy go WordPress (Ustawienia -> Bezpośrednie odnośniki).
  Nad linią `# BEGIN WordPress` są podniesione limity PHP (`memory_limit`, `max_execution_time`,
  `max_input_vars`).
- `public_html/cms/wp-content/mu-plugins/mos-headless.php` - kopia pliku z
  [wordpress/mu-plugins/](wordpress/mu-plugins/). Przekierowuje publiczną część WP na stronę
  główną, ukrywa listę użytkowników w API, wyłącza XML-RPC. Po zmianie pliku w repozytorium
  wgraj go ponownie.
- `public_html/cms/wp-content/mu-plugins/mos-deploy.php` - kopia pliku z
  [wordpress/mu-plugins/](wordpress/mu-plugins/). Przycisk "Aktualizuj stronę" i kafelek
  w Kokpicie. Działa tylko, gdy w `wp-config.php` jest `MOS_DEPLOY_TOKEN`.
- Kopie zapasowe plików i bazy robi hosting codziennie (przywracanie w panelu hostingu).
  Przed większymi zmianami (aktualizacje, zmiana domeny) zrób własną: eksport bazy w phpMyAdmin
  i pobranie `wp-content`.

## Automat aktualizacji - konfiguracja (jednorazowo)

Automat łączy się z serwerem przez SFTP **subkontem** ograniczonym do `public_html`
(założył je administrator hostingu) i loguje się **kluczem SSH** (zalecane) albo hasłem subkonta.

**Wariant z hasłem** (gdy nie da się dodać klucza na serwerze): pomiń punkty 1-2, w punkcie 3
zaloguj się w WinSCP hasłem subkonta, a w punkcie 5 zamiast `SFTP_KEY` dodaj sekret
`SFTP_PASSWORD` z hasłem subkonta. Gdy później klucz trafi na serwer, dodaj `SFTP_KEY` i usuń
`SFTP_PASSWORD` - przy obu ustawionych automat i tak używa klucza.

**Wariant FTPS** (subkonto działa tylko przez FTP - tak jest na mos.tiu.pl): FTP z obowiązkowym
szyfrowaniem TLS i sprawdzaniem certyfikatu. Pomiń punkty 1-2 i 4. W WinSCP: protokół FTP,
"Jawne szyfrowanie TLS/SSL", port 21. W punkcie 5 ustaw: `SFTP_HOST` = nazwa serwera z jego
certyfikatu (na mos.tiu.pl: `revtrzypiec.grand-media.biz`, nie domena strony - inaczej
sprawdzenie certyfikatu się nie powiedzie), `SFTP_USER`, `SFTP_PASSWORD` oraz zmienną
`DEPLOY_PROTOCOL` = `ftps`. `SFTP_KEY` i `SFTP_KNOWN_HOSTS` nie są potrzebne.

Repozytorium jest publiczne, więc publiczne są też logi automatu (GitHub -> Actions).
Sekrety są w logach automatycznie zamaskowane. Konto GitHub właściciela repozytorium musi
mieć włączone logowanie dwuskładnikowe (2FA), bo sekrety dają dostęp do plików na serwerze.

1. **Klucz SSH.** W PowerShellu, w folderze poza repozytorium (np. `D:\Kopie`):
   `ssh-keygen -t ed25519 -C "github-actions-mos" -f mos_deploy`. Przy pytaniu o hasło
   (passphrase) dwa razy Enter - automat nie może go wpisać. Powstaną dwa pliki:
   `mos_deploy` (prywatny, tajny) i `mos_deploy.pub` (publiczny).
2. **Klucz publiczny na serwer** dla subkonta, według instrukcji hostingu:
   https://cyberfolks.pl/pomoc/logowanie-ssh-z-uzyciem-klucza/
3. **Test w WinSCP:** logowanie subkontem (SFTP, port 22), Zaawansowane -> SSH ->
   Uwierzytelnianie -> plik klucza prywatnego `mos_deploy` (WinSCP zaproponuje konwersję do
   `.ppk` - zgódź się). Sprawdź, w jakim katalogu jesteś po zalogowaniu i czy widać folder
   `cms`. Jeśli widać od razu, `SFTP_REMOTE_DIR` zostaw puste. Jeśli nie, wpisz tam ścieżkę
   do `public_html` widoczną w WinSCP. Zapisz też odcisk klucza serwera (SHA-256), który
   WinSCP pokaże przy pierwszym połączeniu.
4. **Klucz serwera:** `ssh-keyscan HOST` (HOST jak w WinSCP). Skopiuj wszystkie wiersze
   bez `#`. Kontrola: `ssh-keyscan HOST | ssh-keygen -lf -` musi pokazać ten sam odcisk
   SHA-256 co WinSCP.
5. **GitHub -> repozytorium -> Settings -> Secrets and variables -> Actions:**

   | Rodzaj | Nazwa | Wartość |
   |---|---|---|
   | Secret | `SFTP_HOST` | adres serwera jak w WinSCP |
   | Secret | `SFTP_USER` | login subkonta |
   | Secret | `SFTP_KEY` | cała zawartość pliku `mos_deploy` (z liniami `-----BEGIN` i `-----END`) - albo zamiast niego: |
   | Secret | `SFTP_PASSWORD` | hasło subkonta (tylko w wariancie z hasłem) |
   | Secret | `SFTP_KNOWN_HOSTS` | wiersze z punktu 4 |
   | Variable | `WP_URL` | `https://mos.tiu.pl/cms` |
   | Variable | `SITE_URL` | `https://mos.tiu.pl` |
   | Variable | `NOINDEX` | `true` |
   | Variable | `SFTP_REMOTE_DIR` | puste albo ścieżka z punktu 3 |
   | Variable | `DEPLOY_PROTOCOL` | puste (SFTP) albo `ftps` (wariant FTPS) |

   Potem usuń `mos_deploy` i `mos_deploy.ppk` z dysku. W razie potrzeby wygenerujesz nowy klucz.
6. **Pierwsze uruchomienie:** plik automatu musi być w gałęzi `main`. GitHub -> Actions ->
   "Aktualizuj stronę" -> Run workflow. Po zielonym znaczniku sprawdź stronę.
7. **Token dla przycisku w WP:** GitHub -> awatar -> Settings -> Developer settings ->
   Personal access tokens -> **Fine-grained tokens** -> Generate new token. Repository access:
   **Only select repositories** -> to repozytorium. Permissions -> Repository permissions ->
   **Actions: Read and write** (nic więcej). Ustaw najdłuższy dostępny termin ważności
   i **zapisz datę wygaśnięcia w kalendarzu** - po niej przycisk pokaże błąd i trzeba
   wygenerować nowy token.
8. W `public_html/cms/wp-config.php`, nad linią `/* That's all, stop editing! */`:
   `define( 'MOS_DEPLOY_TOKEN', 'token z punktu 7' );`
   Token nie trafia do repozytorium ani do wiadomości - tylko do tego pliku.
9. Wgraj [wordpress/mu-plugins/mos-deploy.php](wordpress/mu-plugins/mos-deploy.php) do
   `public_html/cms/wp-content/mu-plugins/`. W Kokpicie WP pojawi się kafelek
   "Aktualizacja strony", a na górnym pasku przycisk.

Gdy repozytorium zmieni właściciela lub nazwę: nowe sekrety i zmienne w nowym repozytorium,
nowy token i w `wp-config.php` dodatkowo `define( 'MOS_DEPLOY_REPO', 'wlasciciel/nazwa' );`.

## Zmiana domeny na mosrozanystok.pl

1. Administrator podpina domenę i certyfikat SSL.
2. Kopia zapasowa bazy i `wp-content`.
3. W bazie WP zamiana `https://mos.tiu.pl` -> `https://mosrozanystok.pl` (cały adres, nie tylko `/cms`,
   bo w treściach są też linki do samej strony) narzędziem, które obsługuje dane serializowane
   (np. wtyczka Better Search Replace, najpierw z "dry run", bez zaznaczania "Zastąp identyfikatory GUID").
   **Nie** zwykłym `REPLACE` w SQL.
4. W `wp-config.php`: `WP_HOME` i `WP_SITEURL` na nowy adres.
5. W zmiennych automatu (GitHub -> Settings -> Secrets and variables -> Actions -> Variables):
   `WP_URL=https://mosrozanystok.pl/cms`, `SITE_URL=https://mosrozanystok.pl`, `NOINDEX=false`.
   To samo w lokalnym `.env`. Następnie "Aktualizuj stronę". Dane SFTP się nie zmieniają,
   o ile domena jest podpięta do tego samego konta i katalogu `public_html`.
6. Przekierowanie 301 z `mos.tiu.pl` na nową domenę (`.htaccess` albo panel hostingu).
7. W WP: Ustawienia -> Czytanie -> odznacz "Proś wyszukiwarki o nieindeksowanie".
