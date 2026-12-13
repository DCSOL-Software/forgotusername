# Changelog

## 1.0.0
- Finalize release metadata, author attribution (MikeFairbanks) and project homepage.
- Document completed RC2 regression, concurrency, failure-path and lifecycle tests and production proxy checks.
- Preserve RC2 executable code, migrations, templates and JavaScript.
- Package under dcsol/forgotusername for installation in the phpBB ext directory.

## 1.0.0-RC2
- Correct all 224 reported phpBB coding-standard violations.
- Improve source formatting, indentation and maintainability.
- Pass PHP syntax validation for all five PHP files under PHP 8.5.13.
- Verify token-level equivalence with RC1 across all five PHP files.
- Document successful RC1 upgrade and recovery testing.
- Rename LICENSE to license.txt to satisfy phpBB packaging requirements.
- Explicitly cast the internally generated expiration timestamp to an integer in the rate-limit cleanup SQL statement.
- Pass phpBB Extension Pre Validator (EPV), dev-master commit 8ecb57b, with zero fatal errors, errors, warnings or notices.
- Verify adjusted token-level equivalence with RC1, accounting for the intentional integer cast.
- No changes to application behavior, database migrations, JavaScript or templates.

## 1.0.0-RC1
- Move fallback template to overall_footer_copyright_append for native footer alignment (tested on dev3).
- Add full GPL v2 license, administrator documentation and changelog.
- Update version metadata. No PHP, JavaScript or migration changes from dev3.

## 1.0.0-dev3
- Keyed rate-limit hashes, revised reservation ordering and reduced database queries.
- Native error logging and email queue integration; recipient language selection with English fallback.
- Improved login link insertion and non-JavaScript fallback.
- Incorporate corrected singular/plural email formatting.

## 1.0.0-dev2
- Correct timestamp migration and improve diagnostic logging and email wording.

## 1.0.0-dev
- Initial username recovery implementation and rate limiting.
