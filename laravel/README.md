# Chirper – Neilas Sceponavicius

Chirper yra mokomojo Laravel kurso mikroblogų programa. Vartotojai gali susikurti paskyrą, prisijungti, rašyti trumpus įrašus, juos redaguoti ir ištrinti. Įrašą gali keisti arba ištrinti tik jo autorius.

Projektas sukurtas pagal [oficialų Laravel kursą](https://laravel.com/learn/getting-started-with-laravel).

Poraštėje Blade šablonas rodo mokinio vardą, pavardę ir klasę. Programos pavadinimas yra „Chirper – Neilas Sceponavicius“, o dizainui pasirinkta žalia spalva.

## Paleidimas

Reikia PHP 8.3 ar naujesnės versijos, Composer, Node.js ir npm.

1. Įdiekite priklausomybes:

   ```sh
   composer install
   npm install
   ```

2. Nukopijuokite `.env.example` į `.env` ir sugeneruokite programos raktą:

   ```sh
   cp .env.example .env
   php artisan key:generate
   ```

   Windows PowerShell aplinkoje naudokite `Copy-Item .env.example .env`.

3. Sukurkite SQLite duomenų bazės failą ir paleiskite migracijas:

   ```sh
   touch database/database.sqlite
   php artisan migrate
   ```

   Windows PowerShell aplinkoje naudokite `New-Item database/database.sqlite -ItemType File`.

4. Paruoškite naršyklės failus ir paleiskite serverį:

   ```sh
   npm run build
   php artisan serve
   ```

5. Atidarykite `http://127.0.0.1:8000`.
