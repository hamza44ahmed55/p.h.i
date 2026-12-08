# p.h.i hup

A small website for a phone repair shop, with a login page backed by MySQL.

## What is here

- `html css js/` - the pages. Open `html css js/p.h.i hup.html` in a browser.
- `img/` - the images.
- `php/p.i.h hup.php` - the login handler (PHP and MySQL).
- `sql/p.h.i.sql` - the database schema.
- `config.example.php` - copy it to `config.php` and fill in your database details.

## Running the login

1. Import `sql/p.h.i.sql` into MySQL.
2. Copy `config.example.php` to `config.php`, set the four values, and keep `config.php` out of git. It is already in `.gitignore`.
3. Serve this folder with PHP and post the login form to `php/p.i.h hup.php`.

## Passwords

The login hashes passwords with `password_hash()` and checks them with `password_verify()`, and the query is a prepared statement, so typed input can no longer change the SQL.

Any row created before this change still holds a plain password and will not log in. Re-hash those rows once each:

```
php -r "echo password_hash('THE_PASSWORD', PASSWORD_DEFAULT), PHP_EOL;"
```

Put the result in that user's `Password` column. After that the login works again and nothing is stored in plain text.

## Known issues

- Some links between the pages point at names that do not exist: the pages link to `sin-in.p.html`, `AI.html`, `wolcem.html`, `uuu.html` and `ttttttsssssss.html`, while the files on disk are `sin-in.p (1).html`, `AI (1).html` and so on. The links also carry a trailing space.
- The slideshow points at `/img/slideshow/`, which is not in this repository, and one image is hotlinked from a stock site with an expiring URL, so it will stop loading.
- The domain the old PHP pointed at, p.h.i_hup.com, does not resolve.

No database credentials are stored in this repository.
