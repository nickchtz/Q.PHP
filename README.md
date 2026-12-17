# PHP Framework — File-Based Routing

A tiny router that mirrors the Next.js App Router conventions, built on plain PHP.

## How it works

`public/index.php` boots the app and hands the request URI to `Router::dispatch()`.
The router walks `app/routes/` to find a `page.php` for the requested path, then
wraps the rendered page in every `layout.php` found from the routes root down to
that page.

## Folder conventions

| File / folder        | Meaning                                                        |
|----------------------|----------------------------------------------------------------|
| `page.php`           | The page component for its directory                           |
| `layout.php`         | Wraps the page and nested layouts (`{{ $content }}` placeholder) |
| `[id]/`              | Dynamic single segment → available as `$params['id']`           |
| `[...slug]/`         | Catch-all (one or more segments) → array of values              |
| `[[...slug]]/`       | Optional catch-all (zero or more segments)                      |
| `not-found.php`      | Custom 404 page (wrapped in the root layout)                    |

Static segments always win over dynamic ones, and layouts are applied
outside-in (root layout → nested layout → page).

## Example routes

| URL          | File                                     |
|--------------|------------------------------------------|
| `/`          | `app/routes/page.php`                    |
| `/about-us`  | `app/routes/about-us/page.php`           |
| `/blog/42`   | `app/routes/blog/[id]/page.php`          |

Inside a page, parameters are available both as `$params['id']` and as the
extracted variable `$id`. Inside a layout, `$content` holds the rendered child.

## Running locally

```bash
php -S localhost:8000 -t public
```

Then visit `http://localhost:8000/`, `/about-us`, `/blog/42`, and an unknown
path to see the 404 page.
