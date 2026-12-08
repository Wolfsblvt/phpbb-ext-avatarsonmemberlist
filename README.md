# Avatars on Memberlist for phpBB

Shows each member's avatar next to their name in the member list.

This is `wolfsblvt/avatarsonmemberlist`, rebuilt for phpBB 3.3. The `master` branch still holds the last release for phpBB 3.1; the rebuild lives on `feat/phpbb-3.3` until it replaces it.

## Requirements

phpBB 3.3 and the PHP version named in `composer.json`. Tested on phpBB 3.3.19 with PHP 8.3 and the prosilver style.

## Install

1. Copy this repository's contents to `ext/wolfsblvt/avatarsonmemberlist` in your board.
2. In the administration panel open **Customise → Manage extensions** and enable **Avatars on Memberlist**.

## Status

Version 2.0.0-dev. It was written fresh for phpBB 3.3 and does not need the old `wolfsblvt/core` extension. Upgrading a board that still has the 3.1 version enabled has not been tested: disable and delete the old version's data first.

English and German are included.

## Licence

[GPL-2.0-only](license.txt), like phpBB itself.
