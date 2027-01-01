# viteschools.ng

The Vite Schools website and its admin portal. Live at https://viteschools.ng. Laravel 12, PHP 8.2 or newer, MySQL or MariaDB. No build step.

## Run it on this Mac (XAMPP)

Start Apache and MySQL in XAMPP, then in Terminal:

```bash
cd /Applications/XAMPP/xamppfiles/htdocs/viteschool-website
/Applications/XAMPP/bin/php artisan site:install
```

This creates the database `viteschool_website`, adds the starting content, and asks for the first admin's email, name and password.
If Apache cannot write files, run `chmod -R 777 storage bootstrap/cache public/uploads` (this Mac only).

- Website: http://localhost/viteschool-website/public
- Admin: http://localhost/viteschool-website/public/admin

## After an update

Run the same command again: `php artisan site:install`. It adds new tables, apps and features and leaves everything you edited alone.

## Put it on viteschools.ng

1. Create a MySQL database and user in cPanel.
2. Upload the whole folder, outside `public_html` if you can, and point the domain at its `public` folder.
   If the domain cannot be pointed there, upload the contents into `public_html`; the `.htaccess` in this folder handles it.
3. Copy `.env.example` to `.env` on the server, then change these lines. Never reuse a key that has been in a zip file or on GitHub. Leave `APP_KEY` empty, because the next step makes a new one:
   ```
   APP_ENV=production
   APP_KEY=
   APP_DEBUG=false
   APP_URL=https://viteschools.ng
   DB_DATABASE=...  DB_USERNAME=...  DB_PASSWORD=...
   MAIL_MAILER=smtp  MAIL_HOST=...  MAIL_PORT=...  MAIL_USERNAME=...  MAIL_PASSWORD=...
   ```
4. Run `php artisan site:install`. To bring over what you entered on the Mac instead, export the database in phpMyAdmin, import it on the server, and upload `public/uploads` and `storage/app/installers`.

If the site is already on the server but shows no schools or apps, its starting content was never loaded. Back up the database, then run step 4.

To replace a key that leaked, run `php artisan key:generate --force`. Everyone signed in to the admin portal has to sign in again.

Keep zip files and database exports out of this folder's Git history. `.gitignore` skips them.

## Everyday jobs

- **Forgotten admin password:** `php artisan site:admin their@email`
- **Testimonials:** open a school in the admin portal, copy its private link and send it. What they write stays hidden until you show it.
- **Schools:** they come from the Viteschool console (Admin, Settings, Console address). Once it has sent its first schools, only schools on its list show. Others are hidden, not deleted. The website keeps its own copy and looks for changes every 10 minutes when someone opens a page with schools, or when you press **Bring in schools now** under Schools. `php artisan schools:refresh` does the same. If the console is down, the website shows the copy it has.
- **Managing the website from the console:** in Admin, Settings, an owner makes a connection code and pastes it in the console. The console then edits the content, settings and enquiries through one signed address, `POST /api/console/site` (`app/Http/Controllers/Api/ConsoleController.php`). Everything stays in this website's database, so the website works when the console is down. New fields in `app/Admin/Registry.php` appear in the console by themselves. Installer files and admin accounts are managed here only.
- **Help guides:** edit them under Help guides. The first ones come from `resources/guides`. The words on the "Who it is for" pages are in `app/Support/Roles.php`; their features come from the admin.
- **App downloads:** Admin, Downloads. Use a store or file link, or upload the file. Uploads are limited by `upload_max_filesize` and `post_max_size` in php.ini.

## Where things are

- `app/Admin/Registry.php`: every admin list and form, and the settings page
- `app/Http/Controllers/SiteController.php`: public pages
- `app/Support/ConsoleSchools.php`: brings in the schools from the console
- `resources/views/site`, `resources/views/admin`: the pages
- `public/css/site.css`, `public/css/admin.css`: the look
- `database/seeders/DatabaseSeeder.php`: starting content, used once

Tests: `composer install`, then `php artisan test`.
