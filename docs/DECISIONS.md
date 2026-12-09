# Decisions

## Meaning

The choices behind Avatars on Memberlist that would be costly to reverse or easy to undo by accident. Where a reason was not recorded, the entry says so.

## Rebuilt for phpBB 3.3 without `wolfsblvt/core`

**Date:** 2026-12-09 · **Status:** Current

The extension is a fresh implementation for phpBB 3.3 and stands on its own. It does not require the `wolfsblvt/core` extension.

**Why.** Not recorded.

## No upgrade path from the 3.1 version

**Date:** 2026-12-09 · **Status:** Current

A board that still has the phpBB 3.1 version disables it and deletes its data before installing this one.

**Why.** Not recorded. The 3.3 code is a fresh implementation, and no in-place upgrade is provided or tested.

## GPL-2.0-only

**Date:** 2026-12-09 (carried over from the 3.1 version) · **Status:** Current

The extension is licensed under GPL version 2 only.

**Why.** phpBB is.

## The repository is named `phpbb-ext-<name>`

**Date:** 2026-12-09 · **Status:** Current

The repository is `phpbb-ext-avatarsonmemberlist`. The extension remains `wolfsblvt/avatarsonmemberlist`.

**Why.** Not recorded.

**Consequence.** The folder on a board is `ext/wolfsblvt/avatarsonmemberlist`, which is not the repository name, so install instructions have to state it.
