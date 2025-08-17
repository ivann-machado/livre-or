<?php
session_start();
require_once 'func.php';
if (!isset($_POST) || !isset($_SESSION['user'])) {
	header("Location: ./");
	exit();
}
else {
	try {
		$_SESSION['dump'] = postComment(getDB(), [
			'commentaire' => isset($_POST['commentaire']) ? $_POST['commentaire'] : ''
		]);
		header("Location: ./#comments");
		exit();
	} catch (Exception $e) {
		$_SESSION['error'] = $e->getMessage();
		header("Location: ./?error=1#addcomment");
		exit();
	}
}
?>