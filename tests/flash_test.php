<?php
//Run with: php tests/flash_test.php (or composer test)
require __DIR__.'/../flash.php';

$failures = 0;
$count = 0;

function check($name, $expected, $actual) {
	global $failures, $count;
	$count++;
	if($expected === $actual) {
		echo "ok   $name\n";
	} else {
		$failures++;
		echo "FAIL $name\n  expected: ".var_export($expected, true)."\n  actual:   ".var_export($actual, true)."\n";
	}
}

function reset_session() {
	$_SESSION = array();
}

// two messages of the same type
reset_session();
flash('notice', 'Your cart was updated.');
flash('notice', 'Discount code SAVE10 was applied.');
check('two same-type messages are kept separately',
	array('Your cart was updated.', 'Discount code SAVE10 was applied.'),
	getFlashMessages('notice'));
check('getFlash joins same-type messages with a space',
	'Your cart was updated. Discount code SAVE10 was applied.',
	getFlash('notice'));
check('flashMessages renders one element per message',
	'<div class="flash flash-notice" role="status">Your cart was updated.</div>'."\n"
	.'<div class="flash flash-notice" role="status">Discount code SAVE10 was applied.</div>'."\n",
	flashMessages());

// duplicates
reset_session();
flash('notice', 'Saved.');
flash('notice', 'Saved.');
check('an identical message is queued once', array('Saved.'), getFlashMessages('notice'));
flash('error', 'Saved.');
check('the same text in another type is kept', array('Saved.'), getFlashMessages('error'));

// escaping and order
reset_session();
flash('error', '<b>bad</b>');
flash('notice', 'A & B');
check('flashMessages escapes and lists notices before errors',
	'<div class="flash flash-notice" role="status">A &amp; B</div>'."\n"
	.'<div class="flash flash-error" role="alert">&lt;b&gt;bad&lt;/b&gt;</div>'."\n",
	flashMessages());

// empty messages
reset_session();
flash('notice', '');
check('an empty message is ignored', false, isFlashMessageType('notice'));

// nothing set
reset_session();
check('getFlash is null when nothing is set', null, getFlash('notice'));
check('getFlashMessages is empty when nothing is set', array(), getFlashMessages('notice'));
check('flashMessages is empty when nothing is set', '', flashMessages());

// sessions written by v1.1.0 (a string per type)
reset_session();
$_SESSION['flash'] = array('notice' => 'Old message.');
check('old string format is read as one message', array('Old message.'), getFlashMessages('notice'));
check('getFlash returns the old string', 'Old message.', getFlash('notice'));
flash('notice', 'New message.');
check('flash appends to an old string', array('Old message.', 'New message.'), getFlashMessages('notice'));
check('flashMessages renders old and new messages',
	'<div class="flash flash-notice" role="status">Old message.</div>'."\n"
	.'<div class="flash flash-notice" role="status">New message.</div>'."\n",
	flashMessages());

reset_session();
$_SESSION['flash'] = array('notice' => 'Saved.');
flash('notice', 'Saved.');
check('a duplicate of an old string is skipped', array('Saved.'), getFlashMessages('notice'));

// presence checks agree with the getters when only empty messages are stored
foreach(array('empty old string' => '', 'empty list' => array(), 'list of empty strings' => array('')) as $name => $stored) {
	reset_session();
	$_SESSION['flash'] = array('notice' => $stored);
	check("$name: isFlashMessage is false", false, isFlashMessage());
	check("$name: isFlashMessageType is false", false, isFlashMessageType('notice'));
	check("$name: getFlash is null", null, getFlash('notice'));
	check("$name: flashMessages is empty", '', flashMessages());
}
reset_session();
$_SESSION['flash'] = array('notice' => '', 'custom' => 'Hi.');
check('isFlashMessage finds a message in any type', true, isFlashMessage());
check('isFlashMessageType is true for the type with a message', true, isFlashMessageType('custom'));
check('isFlashMessageType is false for the empty type', false, isFlashMessageType('notice'));

// unsetFlash
reset_session();
flash('notice', 'Hi.');
unsetFlash();
check('unsetFlash clears messages', false, isFlashMessage());
check('getFlash is null after unsetFlash', null, getFlash('notice'));
flash('notice', 'After clear.');
check('flash works after unsetFlash', array('After clear.'), getFlashMessages('notice'));

echo "\n".($count - $failures)."/$count passed\n";
exit($failures ? 1 : 0);
