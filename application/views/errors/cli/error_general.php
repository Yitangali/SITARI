<?php
	$title = isset($heading) ? $heading : 'Error';
?>
An Error Was Encountered

<?php echo $title, "\n\n", isset($message) ? strip_tags($message) : ''; ?>
