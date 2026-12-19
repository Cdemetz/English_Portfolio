# English Portfolio – Clément Demetz

Personal resume & portfolio website, online at [clement-demetz.com](https://clement-demetz.com).
First built for an English course at IUT Annecy.

**Tech stack:** Laravel 13 (Blade templates), hand-written CSS3 and vanilla JavaScript. No database, no npm, no CMS.

## Run it on your computer

Requires PHP 8.3 or later and Composer.

```
composer install
copy .env.example .env
php artisan serve
```

Then open http://localhost:8000. Tests: `php artisan test`.

## Where to change things

| To… | Edit |
|---|---|
| add a page | one line in `config/site.php` + `resources/views/pages/<name>.blade.php` |
| add or edit a project | `config/projects.php` |
| add a photo to the gallery | `config/gallery.php` |
| change the header, menu or footer | `resources/views/components/` |
| change the design | `public/assets/css/` |

## Deployment

Each push on `main` runs the tests on GitHub, then publishes the site on the `production` branch
(`.github/workflows/deploy.yml`), which the hosting puts online. The server needs PHP 8.3 or later and no `.env` file.
