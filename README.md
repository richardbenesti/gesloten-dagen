# Horeca instellingen

WordPress plugin that blocks WooCommerce orders on fixed closed weekdays and on holidays, and adds an 18+ check at checkout, for every order or only with alcohol in the cart. Settings: WooCommerce > Settings, tabs "Gesloten dagen", "18+ controle" and "Bestellen". The last one has three options for ordering, all off by default: no preselected time slot, no coupon form at checkout, and a clear message for an expired cart. The interface is in Dutch and the time zone is Europe/Amsterdam. Works with the WooCommerce Food plugin.

## Releasing a new version

1. Change `gesloten-dagen.php` on a branch. Raise `Version:` at the top and add a `vX.Y.Z` entry to the changelog in the same file, in Dutch: it becomes the release notes and shows in WordPress under "View details".
2. Add a check to `tests/test.php` for what changed and run `./build.sh`.
3. Open a pull request. Merging it to `main` releases the new version automatically.
4. In WordPress, go to Dashboard > Updates, click "Check again" and update the plugin.

A merge without a new version number is tested but not released.

## Rolling back

Download the zip of an older version from Releases, then Plugins > Add Plugin > Upload Plugin > "Replace current with uploaded".

## How it works

- The plugin was called "Gesloten Dagen" until 3.1.0. Folder, file, repository and option name keep `gesloten-dagen`: installed versions need them to update.
- `closure()` and `is_closed_on()` decide if a date is closed. Everything else uses them.
- The server blocks orders. The script in the footer only corrects the banner and buttons on cached pages. It can't restore buttons the server left out, so `prevent_caching()` keeps the menu, shop, product and category pages out of the cache on closed days.
- `check_update()` reads `version.txt` from the latest release and the details popup reads `changelog.txt`; `build.sh` makes both. The repository must stay public for this to work.
- All tabs save to one option. `TABS` lists which settings belong to which tab, so saving one tab keeps the others. Add every new setting there.
- `needs_age_check()` decides if the 18+ box is needed, for the page and for the server. No products selected means: on every order.
- The time slot and cart options work on the field `exwfood_time_deli` and the request `exwf_update_quantity` of the WooCommerce Food plugin. Check both after a big update of that plugin.
- Changed settings clear the page cache of WP Super Cache (`clear_page_cache()`). With another cache plugin, clear the cache yourself.
- `tested` in `check_update()` is the newest WordPress version the plugin was tested with. Raise it only after a test; WordPress shows "Not tested" on newer versions.
- The icon on the updates page is `assets/icon-256x256.png` on `main`, made from `assets/icon.svg`. Keep the file name: installed versions link to it.
