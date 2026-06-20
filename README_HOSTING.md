# Becky's Stores — Hosting Guide & What Was Cleaned

## Why your site wasn't hosting properly
This is a **PHP + MySQL** website (it has a database, `beckys_stores.sql`, and
forms that save to it). You can't host a site like this on a plain "static
file" host (the kind that only takes HTML/CSS/JS) — you need a host that
runs **PHP 8** and gives you a **MySQL database**. That's almost certainly
why things weren't working.

You also had a complete duplicate copy of the entire site sitting inside a
`beckystores/` subfolder, which doubled the upload size and could confuse a
host into showing the wrong version. That's been removed (see changelog).

---

## How to host it (step by step)

### 1. Get PHP + MySQL hosting
Any shared hosting plan that lists "PHP" and "MySQL" support works — for
example Hostinger, Truehost, or any cPanel-based host. You don't need
anything fancy or expensive; the cheapest shared plan is enough for this
site.

### 2. Create the database
1. In your host's control panel (usually cPanel), open **phpMyAdmin** or
   **MySQL Databases**.
2. Create a database (note the exact name, e.g. `username_beckys_stores` —
   most shared hosts prefix it with your account name).
3. Create a database user with a password, and attach it to that database
   with full privileges.
4. Open **phpMyAdmin**, select your new database, click **Import**, and
   upload `beckys_stores.sql` from this package. This creates the
   `newsletter`, `contact_messages`, `reviews`, and `ambassadors` tables.

### 3. Update `db.php` with your real credentials
Open `db.php` and replace the placeholder local values:
```php
define('DB_HOST', 'localhost');          // usually stays 'localhost'
define('DB_USER', 'your_db_username');   // from step 2
define('DB_PASS', 'your_db_password');   // from step 2
define('DB_NAME', 'your_db_name');       // from step 2
```

### 4. Upload the files
Upload everything in this package **except the `_archived_unused` folder**
to your hosting account's web root (often called `public_html`). You can do
this via your host's File Manager or FTP (e.g. FileZilla).

### 5. Turn on HTTPS
Most hosts offer a free SSL certificate (often called "AutoSSL" or "Let's
Encrypt") in the control panel — turn it on. The `.htaccess` file included
here will then automatically redirect visitors from `http://` to the secure
`https://` version.

### 6. Test it
Visit your domain and check: the homepage loads, images show, the
newsletter sign-up form on the homepage works, and the Contact/Reviews/
Ambassador forms submit successfully (this confirms the database
connection is working).

---

## What I changed (and didn't)
Nothing about how your site **looks** was changed. Everything below is
behind-the-scenes cleanup and fixes:

✅ **Removed the duplicate `beckystores/` folder** — it was an older,
out-of-date copy of the whole site (it didn't even have the database
connection code), just taking up space.

✅ **Fixed a genuine typo bug** on the Contact page — your email was
displaying as `namposyarabecca"gmail.com` (a stray quote mark instead of
`@`). It now correctly shows `namposyarabecca@gmail.com`.

✅ **Archived (not deleted) unused files** into `_archived_unused/` — these
were never linked anywhere on the live site, so removing them from the main
folder doesn't affect anything visitors see:
- `story.php`, `keeps.php`, `sale.php` — old/unfinished draft pages, not
  linked from your menu anywhere
- `ambassadors.txt`, `reviews.txt` — leftover data files from before the
  site used a database (the live Ambassadors/Reviews pages now use the
  database, not these files)
- `be9.jpg`, `beck.jpg` — two images not used on any page

If you want any of these back, just move them out of `_archived_unused/`.

✅ **Compressed all images** — resized anything larger than 1600px and
optimized quality. Total image weight dropped from ~9.3MB to ~7.6MB (your
biggest image, `pix11.jpg`, went from over 1MB to about 400KB) with no
visible quality loss. This will noticeably speed up page loads.

✅ **Minified CSS and JS** — created `style.min.css`, `ambassadors.min.css`,
and `script.min.js` (smaller, faster-loading versions) and pointed the
pages at them. Your original, easy-to-edit `style.css`, `ambassadors.css`,
and `script.js` files are still there if you ever want to make design
changes — just remember to re-minify after editing, or ask me to.

✅ **Added proper SEO headings and meta descriptions** — pages like Home,
New Arrivals, Best Sellers, Bottoms, Dresses, Bags, and Our Story were
missing a proper `<h1>` (the most important heading for Google). I promoted
each page's existing title text to `<h1>` and updated the matching CSS so
it still looks exactly the same. I also added a unique, relevant meta
description to every page so search results show useful preview text.

✅ **Checked every internal link and image reference** — all menu links,
footer links, and image paths on the live pages are valid; nothing was
broken. (The only "broken" images found were in the unused `keeps.php`
draft, which is now archived.)

✅ **Verified accessibility basics** — every image already had descriptive
`alt` text, which is great for screen readers and SEO.

✅ **Verified responsiveness** — your CSS already has mobile/tablet
breakpoints for the main layout and the ambassadors page; no changes
needed there.

✅ **Validated all PHP code** — ran every `.php` file through PHP's syntax
checker; all 19 pages pass with zero errors.

✅ **Added a `.htaccess` file** for security:
- Forces HTTPS once SSL is enabled on your host
- Blocks direct browser access to `db.php` and the `.sql` file (so no one
  can view your database credentials or download your schema)
- Turns off directory listing (so people can't browse your folder
  contents directly)
- Adds basic browser caching for faster repeat visits

⚠️ **One thing to double check yourself**: your WhatsApp number and email
are shown in plain text on the Contact page. That's normal for a small
business site, just flagging it so it's a deliberate choice, not an
oversight.

---

## A note on "unused code"
I did look for unused CSS classes and JavaScript — there's very little
waste in your actual `style.css`/`script.js` (only 3 CSS classes weren't
used anywhere, not worth the risk of removing). The real bloat was the
duplicate folder and the unlinked draft pages, both handled above.
