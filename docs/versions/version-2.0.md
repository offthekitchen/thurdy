# Version 2.0

**Status:** In progress  
**Base:** main

## Summary
Thurdy reads and writes through the shared datalayer, the same way the other sites do.

## Changes

### Features
- **datalayer** (version2.0-feature-datalayer): Replace the old class layer with the shared PDO repositories.
  - What changed: Public pages and shared helpers load songs, CDs, reviews, awards, performances, drops, and comments through `offthekitchen.com/datalayer`. Local Thurdy data classes were removed. Drop photos on the art and song pages use `images/drops/`.
  - Why: One data-access style across the sites, without the legacy mysqli classes.
- **syncable** (version2.0-syncable): Add a sync-licensing page with previews that play on the site.
  - What changed: `Syncable.php` lists Immortality, Afternoon with Einstein, Drive Myself Insane, You Don't Mean a Thing to Me, The Loop, and You're So Cute. Each song has instrumental and full players. `stream-sync.php` streams only those allowlisted files, and `.htaccess` refuses a direct request for the same filenames. The players have no download link. The homepage links to the sync page. Song descriptions other than Immortality are placeholder text.
  - Why: Someone considering a track for sync can listen on the page without being handed the MP3.
- **sinking-ships** (version2.0-feature-sinking-ships): Add ships that sink on the colored Syncable bands.
  - What changed: Each colored song band on `Syncable.php` shows a ship just above the title. Gold uses `ship1.png`, brown uses `ship2.png`, and orange uses `ship3.png`. On each visit a ship picks a random spot across the wave, kept 20px in from either edge, and a random clockwise spin from the slow lean up to eight times that speed. Sink speed stays 40 pixels per second. A ship starts when it is 200px from the top of the browser, or immediately if clicked first. It sinks straight down to the bottom of the page. A click while it is sinking or parked sends it back to its spot. Those speeds live at the top of `javascript/syncable-ships.js`.
  - Why: The colored bands already break up the song list. The ships make that pattern playful as someone scrolls the catalog.
- **syncable-seo** (version2.0-feature-syncable-seo): Describe the sync catalog for music supervisors and independent filmmakers.
  - What changed: Syncable keeps the SYNC-ABLE header and the same songs and players. The search title, description, canonical URL, and structured data describe original songs for film, TV, and sync, with instrumental and vocal versions and direct licensing. The song list is one catalog, so a future song is one new entry plus the mp3s and `stream-sync.php` keys. The sitemap includes `Syncable.php`. Home, Music, and the footer link to it. The shared head now uses a page's own description when one is set, and the Open Graph site name is Thurdy.
  - Why: Supervisors and indie filmmakers looking for odd, original songs should be able to find this page and tell it apart from typical library music.

### Bugfixes

## Test notes
- Pages to check: home, Music, a CD, a song, Lyrics, Art, Drops, Where, Comment, tracks, Chatter, Syncable
- Syncable checks: each player plays and seeks; opening a protected MP3 directly is refused; an older public file such as `mp3/1.mp3` still plays. Ships sit above the colored titles at different left-to-right spots. Scrolling a ship to 200px from the top starts the sink. Clicking a resting ship starts it early. Clicking a sinking or parked ship returns it. A returned ship stays put while it is still inside the 200px line. Hard-refresh if an older stylesheet is cached.
- Syncable SEO checks: the visible header still says SYNC-ABLE, the document title and meta description describe original songs for film and TV, the sitemap lists `Syncable.php`, and Home, Music, and the footer link to the page. About still uses `Thurdy - What is Thurdy?` as its meta description.
- Special setup steps: `DATALAYER_DIR` must point at the shared datalayer. `tracks.php` still reports `CANT GET TRACKS` when `thurdy_song` is not in this database.
