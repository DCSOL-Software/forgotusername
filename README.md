# Forgot My Username 1.0.0

Author: MikeFairbanks (dcsol). Licensed under GPL-2.0-only; see license.txt.

Adds a username recovery link to the full login page. Eligible account usernames are sent to the registered email address, including multiple active accounts sharing an address. No passwords or account settings are changed. English is the only bundled translation. No core edits are required.

Project homepage: https://www.dcsol.com/software/phpbb/forgotusername/

## Requirements and status

Version 1.0.0, not an approved phpBB Extensions Database release. Declared requirements: phpBB >=3.3.19 and <3.4.0@dev, PHP >=7.2. Functional testing was performed on phpBB 3.3.19 with PHP 8.5.13 and MySQL 8.4.13; other versions and styles are not certified. Board-wide email must be enabled and working. Prosilver login integration and its non-JavaScript footer fallback were tested.

## Installation

Extract the archive into the board's ext directory so composer.json is at ext/dcsol/forgotusername/composer.json. In ACP > Customise > Manage extensions, enable Forgot My Username. Purge the board cache if needed. Verify the login link and test recovery with an account you control.

## Upgrade

Back up the board files and database. Disable the extension, replace its directory with the new package (do not leave obsolete template files), and enable it again. Purge cache if needed. Do not select Delete data unless you intend to reset extension data. Upgrades from dev2 create a keyed hashing secret; old unkeyed reservations expire naturally and limits effectively reset. RC1, RC2 and 1.0.0 have the same migrations as dev3. Test the upgrade on a non-production board first.

## Disable and uninstall

Disable in Manage extensions to remove the link and route while preserving extension data. To uninstall completely, select Delete data after disabling; this removes the rate-limit table, secret and migration records. Then remove ext/dcsol/forgotusername. No user accounts are removed.

## Security and privacy

The form uses phpBB form-token validation and a generic confirmation for valid submissions. Normal and founder accounts are eligible; inactive accounts are excluded. Rate limits use HMAC-SHA256 identifiers and unique database slots: five per IP per 15 minutes, one per email per 15 minutes, and 100 globally per hour. These are expiring reservations, not calendar windows. Unknown addresses also consume reservations. Repeated email requests do not consume additional global slots, but an email reservation can be consumed when the global limit is exhausted. Distributed requests can exhaust the global allowance. Expired reservations are cleaned on valid recovery attempts. The secret is stored in board configuration; protect database backups and configuration access. Hashes are pseudonymous, not anonymous.

Native phpBB email queuing is used when configured; otherwise delivery is immediate. SMTP and other processing differences may permit timing-based account enumeration. Generic responses do not eliminate that risk. Verify that phpBB receives the real client IP through trusted reverse proxies; do not trust arbitrary client-supplied forwarding headers. Review phpBB error logs for delivery or database failures. Queued email may be delayed by cron and board activity.

## Validation status

Dev3 passed the planned functional tests for installation, recovery, rate limits, inactive accounts, email queue, disable and uninstall. The relocated footer template passed visual tests in both JavaScript modes and a recovery smoke test. An invalid CSRF token was rejected without new reservations. RC1 upgrade testing confirmed preservation of the hashing secret and existing rate-limit reservations, followed by successful username recovery.

RC2 passes the phpBB coding-standard scan with zero reported violations using senky/phpbb-coding-standard and PHP_CodeSniffer 3.13.6. The ruleset produces a deprecated sniff warning, which is a tooling issue rather than an extension violation. All five PHP files pass syntax validation under PHP 8.5.13 and token-level equivalence testing against RC1, ignoring whitespace and normalizing equivalent elseif and else if statements.

RC2 passes phpBB Extension Pre Validator (EPV), dev-master commit 8ecb57b, with zero fatal errors, errors, warnings or notices. The license filename was corrected to license.txt, and an explicit integer cast was added to the rate-limit cleanup SQL statement. Subsequent coding-standard, PHP syntax and adjusted token-equivalence checks all passed.

RC2 completed functional regression testing, including single and multiple eligible accounts, inactive-account exclusion, duplicate requests, CSRF rejection, IP and global limits, upgrade data preservation, disable/re-enable, complete uninstall and clean installation. Three concurrency tests of ten independent sessions each respected the configured limits under the tested conditions. Simulated rate-limit database and SMTP failures produced generic visitor responses and diagnostic logs; normal recovery resumed after restoring the services.

Production infrastructure checks on the intended deployment verified client IPv4 identification, observed IPv6 visitor identification, resistance to the tested forwarding-header spoofing attempts, and blocked direct-origin IPv4 HTTP and HTTPS access from the test client. No globally scoped IPv6 address was assigned to the reverse proxy. Administrators must independently verify their own proxy configuration.

Version 1.0.0 retains the RC2 executable code, migrations, templates and JavaScript. Changes are limited to release metadata, documentation, copyright attribution and archive layout. Final package validation and production deployment are separate steps. Passing EPV does not constitute official phpBB Extensions Database approval or a comprehensive security audit.
