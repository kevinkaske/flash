# Changelog

## Unreleased

## v1.2.0 - 2026-12-14
### Added
- `getFlashMessages($type)` returns the messages of a type as an array.

### Changed
- Messages are stored as a list per type in `$_SESSION['flash']` instead of one string. Sessions saved by v1.1.0 or
  earlier are still read.
- `flashMessages()` prints one element per message, and `getFlash()` joins messages with a space.
- `flash()` skips empty messages and messages identical to one already queued of the same type.

### Fixed
- Two messages of the same type no longer run together without a separator.
- `isFlashMessage()` and `isFlashMessageType()` return false when only empty messages are stored, matching `getFlash()`
  and `flashMessages()`.
