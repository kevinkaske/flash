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

Style them with the `flash`, `flash-notice` and `flash-error` classes.

Reading messages doesn't clear them. Call `unsetFlash()` once they've been shown, so they don't appear again on the
following page. ([Pooch](https://github.com/kevinkaske/pooch) does this for you after each page is rendered.)

## Functions
| Function | Description |
| --- | --- |
| `flash($type, $message)` | Sets a message of the given type. Calling it again with the same type adds to the message. |
| `flashMessages()` | HTML for the `notice` and `error` messages, escaped. Doesn't clear them. |
| `getFlash($type)` | The raw message of the given type, or `null`. Escape it before printing it in HTML. |
| `isFlashMessage()` | True when any message is set. |
| `isFlashMessageType($type)` | True when a message of the given type is set. |
| `unsetFlash()` | Clears all messages. |
