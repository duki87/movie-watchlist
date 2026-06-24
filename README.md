# Movie Watchlist API

REST API aplikacija koja omogućava korisnicima da kreiraju i upravljaju kolekcijom filmova za gledanje.

Kada korisnik doda film, aplikacija koristi eksterni API servis (omdbapi) da preuzme informacije o filmu i sačuva relevantne podatke lokalno.

## Tehnologije

- Laravel
- MySQL
- Laravel Sanctum (API authentication)
- OMDb API

# Pokretanje projekta

## 1. Kloniranje projekta

```bash  
git clone https://github.com/duki87/movie-watchlist.git 
```

## 2. Instalacija dependency-ja

```
composer install
```

## 3. Environment konfiguracija

Kopirati `.env.example`:

```
cp .env.example .env
```

Generisati Laravel key:

```
php artisan key:generate
```

U `.env` fajlu podesiti DB konekciju:

```
DB_DATABASE=movie_watchlist
DB_USERNAME=root
DB_PASSWORD=
```
## 4. OMDb API konfiguracija

Aplikacija koristi OMDb API za dobijanje podataka o filmovima.

API ključ se može kreirati na:

[https://www.omdbapi.com/apikey.aspx](https://www.omdbapi.com/apikey.aspx)

Nakon kreiranja ključa potrebno je dodati vrednost u `.env`:

```
OMDB_API_KEY=your_api_key_here
OMDB_API_URL=https://www.omdbapi.com/
```

API konfiguracija se učitava kroz Laravel `config/services.php`.

## 5. Migracije

Pokrenuti:

```
php artisan migrate
```

## 6. Pokretanje aplikacije

```
php artisan serve
```

API će biti dostupan na:

```
http://localhost:8000
```
# Authentication

Za autentifikaciju korisnika je korišćen Laravel Sanctum. Vremensko ogranicenje tokena postavljeno je na 60 min. Sanctum je izabran zato što je u pitanju jednostavan REST API koji koristi token-based autentifikaciju. Sanctum omogućava jednostavnu integraciju sa Laravel API rutama i zvanično je Laravel rešenje za API autentifikaciju.

Nakon uspešnog login-a API vraća token koji se koristi za pristup zaštićenim endpointima kroz:

```
Authorization: Bearer {token}
```

----------

# Decisions and trade-offs

## Struktura aplikacije

Aplikacija je organizovana tako da se poslovna logika ne izvršava direktno u kontrolerima.

Korišćeno je:

-   Form Request klase za validaciju request-ova
-   DTO objekti za prenos podataka između slojeva
-   Service klase za poslovnu logiku
-   API Resource klase za formatiranje response podataka
-   Enum za status watchlist item-a

Primer:

`OmdbApiService` - Koristi se isključivo za komunikaciju sa OMDb API servisom.

`WatchListService` - Sadrži logiku vezanu za watchlist stavke (dodavanje filma, brisanje, izmena, rad sa bazom itd)

## Dodavanje filmova u watchlist

Prilikom dodavanja filma, podaci se preuzimaju sa OMDb API-ja i čuvaju lokalno u `watchlist_items` tabeli.

Na ovaj način:
-   nije potrebno pozivati eksterni API pri svakom prikazu watchlist
-   aplikacija nije zavisna od dostupnosti eksternog servisa
-   responsee vreme je krаće

Za potrebe ovog projekta ovo je jednostavniji pristup. Za veći sistem primenio bih uvođenje posebne `movies` tabele u kojoj bi bili podaci o filmovima, dok bi `watchlist_items` sadržao samo vezu ka filmu (movie_id) i korisničke podatke (status, ocena itd.).

## Status watchlist item-a

Status je implementiran kroz PHP enum:

```
to_watch
watching
watched
```

Model WatchListItem koristi castovanje tako da se vrednost iz baze automatski pretvara u enum instancu.

## Error handling

Uveo sam custom exception klasu za specifične slučajeve, npr:

-   MovieAlreadyExistsException (kada korisnik pokusa da doda film koji je već na njegovoj watchlisti)

Ideja je da se greške vezane za poslovnu logiku ne tretiraju isto kao sistemske greške.

Sa više vremena dodatno bih proširio ovaj deo kroz:

-   više custom exception klasa
-   standardan format API error response-a
-   detaljnije upravljanje greškama eksternog API servisa
-
## Testiranje

Napravljen je jednostavan feature test:

`WatchListTest`

On teestira osnovni tok kreiranja watchlist stavke.

Kod većeg projekta dodao bih jš testova:

-   test sprečavanja duplog unosa istog filma istom korisniku
-   proveru da li korisnik može pristupiti tuđim watchlist stavkama
-   test update i delete operacije nad watchlistom
-   testiranje aplikacije kada eksterni API servis nije dostupan

## Watchlist listing, filtering and pagination

Lista watchlist stavki podržava filtriranje po statusu i paginaciju. Paginacija je uključena po default-u kako bi se izbeglo vraćanje velikog broja stavki odjednom.

Primer:

GET /api/watchlist?status=watched

Status filter je implementiran na nivou query-ja kako bi se filtriranje izvršilo direktno u bazi umesto filtriranja podataka nakon učitavanja.

# Further improvements

Sa više vremena neke stvari koje bih dodatno implementirao:
-   više testova i pokrivanje kritičnih scenarija testovima
-   bolji error handling
-   logovanje važnih događaja i grešaka u aplikaciji
-   caching podataka sa eksternog API-ja
-   queue/job za asinhrono preuzimanje podataka sa API servisa
-   poseban movie model i relaciju između filmova i korisničkih watchlist stavki
- Uvođenje Laravel Policy za autorizaciju watchlist stavki kako bi se pravia pristupa resursima izdvojila iz kontrolera/servisa.
