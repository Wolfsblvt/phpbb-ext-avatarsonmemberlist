# Contributing

## Meaning

How to propose a change to Avatars on Memberlist: what fits, what to check, and how it gets in.

## What fits

Fixes and translations are welcome as pull requests against `main`. For a new feature, open an issue first; this extension is meant to [stay small](docs/VISION.md).

- No edits to phpBB core.
- It has to work on a stock board with prosilver.
- Code and comments are in English. If you add or change a language string, update `en` and `de`.

## Check your change

There is no test suite. Enable the extension on a phpBB 3.3 board using the [commands](AGENTS.md#commands), open the member list, and say in the pull request which phpBB and PHP versions you used.

## Keeping your branch current

Rebase onto `main` instead of merging it into your branch; `main` keeps a linear history.

Security problems go through [private reporting](SECURITY.md), not a pull request or issue.
