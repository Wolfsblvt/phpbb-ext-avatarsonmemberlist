# Project map

## Meaning

Where the parts of this phpBB extension live. The layout follows what phpBB loads by convention, so renaming or moving the extension files breaks it.

## Layout

| Path | Holds | Why it matters |
| --- | --- | --- |
| `composer.json` | Extension name, version, display name and declared phpBB and PHP versions | phpBB reads it to list the extension |
| `ext.php` | The empty extension class | phpBB's entry point for enable, disable and purge |
| `styles/prosilver/template/event/memberlist_body_username_prepend.html` | Prints the avatar before each username | The file name is the phpBB template event it hooks |
| `styles/prosilver/template/event/memberlist_body_page_header_after.html` | Includes the stylesheet | Only member list pages run this event, including the find-member popup; phpBB moves the link into the page head |
| `styles/prosilver/theme/avatarsonmemberlist.css` | Size and spacing of the avatar | All of the extension's styling |
| `event/listener.php`, `config/services.yml` | Passes the viewer's **Display avatars** preference to both templates | Without it the templates show nothing |
| `language/en/`, `language/de/` | The extension's name in each language | Nothing loads these files at present; the name shown in the administration panel comes from `composer.json` |
| `license.txt` | GPL version 2 | |
| `docs/` | Project documentation and the README screenshot | Not read by phpBB |

## Entry points

- **Start reading here:** the username template event. It prints the avatar; the other files decide when and how.
- **Run it:** see [Commands in AGENTS.md](../AGENTS.md#commands).
- **Tests:** none.

There is no migration: phpBB's member list already provides each row's avatar to the template.
