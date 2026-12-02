# Setup

Requires PHP, Composer, Node.js/npm, and MySQL. XAMPP can provide PHP and MySQL.

1. After cloning the repository, open a terminal in the project folder and run:

   ```powershell
   Copy-Item .env.example .env
   composer install
   npm ci
   php artisan key:generate
   ```

   Create `.env` and generate the key only on the first setup. Keep an existing `.env`.

2. Start MySQL and create an empty database named `animalstays` (for example, through phpMyAdmin). Set these values in `.env`, using your own database credentials:

   ```dotenv
   APP_URL=http://localhost:8000
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=animalstays
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. Create the database tables:

   ```powershell
   php artisan migrate
   ```

4. Run Laravel and Vite in separate terminals:

   ```powershell
   php artisan serve
   ```

   ```powershell
   npm run dev
   ```

   Keep both running and open [http://localhost:8000](http://localhost:8000).
