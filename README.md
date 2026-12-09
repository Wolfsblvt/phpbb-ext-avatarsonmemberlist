# Avatars on Memberlist for phpBB

[![Licence: GPL-2.0-only](https://img.shields.io/badge/licence-GPL--2.0--only-blue)](license.txt)
[![phpBB 3.3.16 or later, 3.3.x](https://img.shields.io/badge/phpBB-3.3.16%2B%20(3.3.x)-0076b1)](composer.json)
[![PHP 7.1.3 or later](https://img.shields.io/badge/PHP-7.1.3%2B-777bb4)](composer.json)

Shows each member's avatar next to their name in the phpBB member list, so you can recognise people at a glance. It is small: no settings, no database changes, no core edits.

![Member list with a small avatar before the names of members who have one](docs/assets/readme/member-list.png)

## Requirements

- phpBB 3.3.16 or later in the 3.3 line, and PHP 7.1.3 or later, as declared in `composer.json`.
- The prosilver style.
- Avatars enabled on the board.

Checked on phpBB 3.3.19 with PHP 8.3 and prosilver. The other declared versions are untested.

## Install

There is no release yet. The current version is `2.0.0-dev` on the `main` branch.

If the board still has the phpBB 3.1 version of this extension, first disable it and delete its data in **Manage extensions**. There is no upgrade path from it.

1. Copy this repository's contents to `ext/wolfsblvt/avatarsonmemberlist` in your board.
2. In the administration panel open **Customise → Manage extensions** and enable **Avatars on Memberlist**.

Open the member list. Members with an avatar now have a small copy of it before their name, in its own proportions. Anyone who has turned off **Display avatars** in their preferences sees the list without them.

If you replace the files of an installed copy, purge the board's cache afterwards.

## Known limits

- Members without an avatar get no placeholder.
- The team page does not show avatars.
- The 3.1 version's enlarge-on-hover, placeholder image and subsilver2 support are not part of this version.

## More

- [What this extension is for](docs/VISION.md)
- [Where things live](docs/PROJECT-MAP.md)
- [Decisions](docs/DECISIONS.md)
- [Contributing](CONTRIBUTING.md) · [Reporting a vulnerability](SECURITY.md)

## License

Licensed under [GPL-2.0-only](license.txt), like phpBB itself, so you may use, change and share it, and shared versions stay under the same licence.
