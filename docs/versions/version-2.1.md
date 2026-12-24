# Version 2.1

**Status:** In progress  
**Base:** main

## Summary
Oddities reviews live in the REVIEW table, and the public site reads them from there.

## Changes

### Features
- **oddities-reviews** (version2.1-feature-oddities-reviews): Store the Oddities book reviews in the database and show them on the public site.
  - What changed: Added `ODDITIES_PRODUCT_ID` (`44`) to the local and production WebsiteSettings files. Added `sql/insert-oddities-reviews.sql` to insert the 11 Oddities reviews with Product ID 44. `Oddities.php` now loads those reviews from `REVIEW` and keeps the stacked quote layout, with a consistent `Author (Source)` cite. The homepage READ section shows the same reviews one at a time in a fade slideshow, keeps a stable height, and leaves `MORE...` beneath the slideshow. The homepage `READ` title now uses `new-cd-title` and is centered in the current text column.
  - Why: The Oddities quotes were hard-coded on the page. Putting them in `REVIEW` makes them maintainable, and the homepage can show more than one review without changing the rest of the READ section.

### Bugfixes

## Test notes
- Pages to check: `http://localhost/thurdy/Oddities.php`, `http://localhost/thurdy/index.php`
- Special setup steps: Run `sql/insert-oddities-reviews.sql` once against the target database before the pages can show the reviews. Do not run it twice, or each review will appear twice. Local `musician_db` already has the 11 rows. Hard-refresh the homepage if an older `thurdy.css` is cached. On the homepage, wait about 9 seconds to see the fade to the next review. `MORE...` should stay beneath the slideshow and open `Oddities.php`.
