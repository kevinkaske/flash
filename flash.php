<?php
//Messages are kept in $_SESSION['flash'] as a list of strings per type:
//array('notice' => array('First.', 'Second.')).
//Sessions written by v1.1.0 or earlier hold a single string per type; every
//function below reads that format too.

function flash($type, $message) {
	$message = (string)$message;
	if($message === '') {
		return;
	}
	// create flash holder
	if(!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
		$_SESSION['flash'] = array();
	}
	$messages = getFlashMessages($type);
	// skip a message that's already queued, e.g. from a double submit
	if(!in_array($message, $messages, true)) {
		$messages[] = $message;
	}
	$_SESSION['flash'][$type] = $messages;
}

function unsetFlash() {
	if(isset($_SESSION['flash'])) {
		$_SESSION['flash'] = null;
	}
}

//The messages of the given type, as a list of non-empty strings (an empty array
//when none are set).
function getFlashMessages($type) {
	if(!isset($_SESSION['flash'][$type])) {
		return array();
	}
	$stored = $_SESSION['flash'][$type];
	// old format: a single string
	if(!is_array($stored)) {
		$stored = array($stored);
	}
	return array_values(array_filter(array_map('strval', $stored), 'strlen'));
}

//The messages of the given type joined with a space, or null when none are set.
function getFlash($type) {
	$messages = getFlashMessages($type);
	if(empty($messages)) {
		return null;
	}
	return implode(' ', $messages);
}

function isFlashMessage(){
	if(!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
		return false;
	}
	foreach(array_keys($_SESSION['flash']) as $type) {
		if(isFlashMessageType($type)) {
			return true;
		}
	}
	return false;
}

function isFlashMessageType($type){
	return count(getFlashMessages($type)) > 0;
}

//HTML for any "notice" and "error" messages, one element per message, escaped,
//ready to print in a layout with "echo flashMessages();".
//Reading the messages doesn't clear them: call unsetFlash() once they're shown
//(Pooch does this after rendering the page).
if(!function_exists('flashMessages')){
	function flashMessages() {
		$html = '';
		$roles = array('notice' => 'status', 'error' => 'alert');
		foreach($roles as $type => $role) {
			foreach(getFlashMessages($type) as $message) {
				$html .= '<div class="flash flash-'.$type.'" role="'.$role.'">'
					.htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
					.'</div>'."\n";
			}
		}
		return $html;
	}
}
?>
