# Laravel Presensi

Laravel Presensi is a website designed to digitally record employee attendance by utilizing GPS and location tracking. This allows companies to monitor employee attendance accurately, ensuring that the attendance data aligns with the employee's physical location. This feature makes the attendance process more efficient and transparent.

## Tech Stack

- **Laravel 11 --> Laravel 12**
- **Laravel Breeze**
- **MySQL Database**
- **TailwindCSS**
- **daisyUI**
- **[barryvdh/laravel-dompdf](https://github.com/barryvdh/laravel-dompdf)**
- **[LeafletJS](https://leafletjs.com/examples/quick-start/)**

## Features

- Main features available in this application:
  - Employee presence
  - Admin panel

## Installation

Follow the steps below to clone and run the project in your local environment:

1. Clone repository:

    ```bash
    git clone https://github.com/Aysalbila/Tugas-Akhir-_-Ayesha-Salsabila.git
    ```

2. Install dependencies use Composer and NPM:

    ```bash
    composer install
    npm install
    ```

3. Copy file `.env.example` to `.env`:

    ```bash
    cp .env.example .env
    ```

4. Generate application key:

    ```bash
    php artisan key:generate
    ```

5. Setup database in the `.env` file:

    ```plaintext
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=laravel_presensi
    DB_USERNAME=root
    DB_PASSWORD=
    ```

6. Run migration database:

    ```bash
    php artisan migrate
    ```

7. Run seeder database:

    ```bash
    php artisan db:seed
    ```

8. Run website:

    ```bash
    npm run dev
    php artisan serve
    ```

