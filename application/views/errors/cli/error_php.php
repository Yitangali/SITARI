<?php
	if (! defined('ENVIRONMENT') OR ! in_array(ENVIRONMENT, array('development', 'testing')))
	{
		return; // Do not print the message
	}

	$colors = array('severity' => "\033[91m", 'message' => "\033[91m", 'filepath' => "\033[35m", 'line' => "\033[35m", 'reset' => "\033[0m");
?>
A PHP Error was encountered

Severity: <?php echo $colors['severity'], $severity, $colors['reset'], "\n"; ?>
Message:  <?php echo $colors['message'], $message, $colors['reset'], "\n"; ?>
Filename: <?php echo $colors['filepath'], $filepath, $colors['reset'], "\n"; ?>
Line Number: <?php echo $colors['line'], $line, $colors['reset'], "\n"; ?>
