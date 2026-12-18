# hibra.org

The public website of HibraOS, built with Laravel.

## Run it here

```
composer install
cp .env.example .env        # then set the MySQL user and password
php artisan key:generate
php artisan migrate
php artisan serve
```

## Where things are

- `config/menu.php`: the main menu, its groups and pages, with an icon for each page.
- `config/icons.php`: the line icons used in the menu and on the pages.
- `config/site.php`: manufacturer and developer details, and the legal pages in the footer.
- `resources/views/layouts/app.blade.php`: the page frame (header, footer).
- `resources/views/home.blade.php`: the Home page.
- `public/css/site.css`, `public/js/site.js`: styles, the menu, and the Home animation.

## Hosting on cPanel

Upload the project above `public_html` and point the domain's document root at `public/`,
or copy `public/` into `public_html` and fix the two paths in `public/index.php`.
