# Plan - Adonia Salon Landing Page Fixes & Enhancements

This file documents the steps planned and executed to resolve issues, improve security, configure clean URLs, set up environment credentials, and enhance SEO.

## Status: Completed

## Tasks Overview

### 1. Malware Cleanup (Security Hardening)
- Remove 6 web shells and backdoor files disguised as uploads/utilities.
- Remove 15 malicious 220-byte `.htaccess` files that overrode safety rules.
- Clean up git index references to deleted `.gz` archives.

### 2. Fix index.php Error
- Remove lines 2 & 3 in `index.php` that attempted to require a compressed backdoor wrapper.

### 3. Migrate Credentials to `.env`
- Extract database variables from `config/db.php` into `.env`.
- Add a lightweight env loader in `config/db.php` to define `DB_HOST`, `DB_NAME`, etc.
- Update migration scripts to read from the env rather than hardcoding credentials.

### 4. Remove `.php` Extensions (Clean URLs)
- Update root `.htaccess` to handle redirects and internal rewrites for clean URLs.
- Rewrite all internal page links to remove the `.php` extension (e.g. `about.php` -> `about`).
- Map root requests and `/index.php` directly to `/`.

### 5. SEO Improvements
- Implement a dynamic Canonical Tag in `includes/header.php`.
- Add a dynamic LocalBusiness Schema JSON-LD structure in `includes/header.php`.
- Create a dynamic `sitemap.php` generating XML routes including active blog posts.
- Link the sitemap in `robots.txt` and map it in `.htaccess`.
