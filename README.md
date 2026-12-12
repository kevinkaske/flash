# Flash
Flash is a Rails-like flash library written in PHP. A flash message is set on one page and shown on the next, for
example "User has been added." after a form saves and redirects. Messages are kept in `$_SESSION`, so a session must be
started.

## Installation (Composer)
```shell
composer require kevinkaske/flash
```

## Usage
After some action is done, set a message and put it in a category such as `notice` or `error`:
```php
<?php flash('notice', 'User has been added.'); ?>
```

On the next page (usually in a layout), print the `notice` and `error` messages:
```php
<?php echo flashMessages(); ?>
```

This prints each message that's set, escaped so text from visitors can't inject HTML:
```html
<div class="flash flash-notice" role="status">User has been added.</div>
<div class="flash flash-error" role="alert">Something went wrong.</div>
```

Each message gets its own element. Calling `flash()` twice with the same type queues both messages, and a message
that's identical to one already queued of that type is skipped, so a double submit doesn't show it twice.

Style them with the `flash`, `flash-notice` and `flash-error` classes.

Reading messages doesn't clear them. Call `unsetFlash()` once they've been shown, so they don't appear again on the
following page. ([Pooch](https://github.com/kevinkaske/pooch) does this for you after each page is rendered.)

## Functions
| Function | Description |
| --- | --- |
| `flash($type, $message)` | Queues a message of the given type. Identical and empty messages are skipped. |
| `flashMessages()` | HTML for the `notice` and `error` messages, escaped. Doesn't clear them. |
| `getFlashMessages($type)` | The raw messages of the given type, as an array (empty when none are set). Escape them before printing them in HTML. |
| `getFlash($type)` | The raw messages of the given type joined with a space, or `null`. Escape it before printing it in HTML. |
| `isFlashMessage()` | True when any message is set. |
| `isFlashMessageType($type)` | True when a message of the given type is set. |
| `unsetFlash()` | Clears all messages. |

## Upgrading from v1.1.0
Messages are now stored as a list per type (`$_SESSION['flash']['notice'] = ['First.', 'Second.']`) instead of one
string. Sessions saved by older versions are still read correctly. If your code reads `$_SESSION['flash']` directly,
switch to `getFlashMessages()` or `getFlash()`.

## Tests
```shell
composer test
```
