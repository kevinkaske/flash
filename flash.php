<?php
function flash($type, $message) {
	// create flash holder
	if(!isset($_SESSION['flash'])) {
		$_SESSION['flash'] = array();
	}
	// set the message
	if(!isset($_SESSION['flash'][$type])) {
		$_SESSION['flash'][$type] = '';
	}
	$_SESSION['flash'][$type] .= $message;
}

function unsetFlash() {
	if(isset($_SESSION['flash'])) {
		$_SESSION['flash'] = null;
	}
}

function getFlash($type) {
	if(isset($_SESSION['flash']) && isset($_SESSION['flash'][$type])) {
		return $_SESSION['flash'][$type];
	}
	
	return null;
}

function isFlashMessage(){
	return isset($_SESSION['flash']);
}

function isFlashMessageType($type){
	return isset($_SESSION['flash'][$type]);
}

//HTML for any "notice" and "error" messages, escaped, ready to print in a layout
//with "echo flashMessages();".
//Reading the messages doesn't clear them: call unsetFlash() once they're shown
//(Pooch does this after rendering the page).
if(!function_exists('flashMessages')){
	function flashMessages() {
		$html = '';
		$roles = array('notice' => 'status', 'error' => 'alert');
		foreach($roles as $type => $role) {
			$message = getFlash($type);
			if(is_string($message) && $message !== '') {
				$html .= '<div class="flash flash-'.$type.'" role="'.$role.'">'
					.htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')
					.'</div>'."\n";
			}
		}
		return $html;
	}
}
?>
