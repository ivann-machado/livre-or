<?php
session_start();
require_once 'func.php';
// var_dump($_SESSION['dump']);
if (isset($_GET['logout'])) {
	logout();
}


include 'views/head.php';

$db = getDB();
include 'views/main.php';
$pages = commentsPages($db);
if (isset($_GET['page']) && !is_numeric($_GET['page']) && $_GET['page'] <= $pages) {
	$_GET['page'] = 0;
}
$comments = listComments($db, isset($_GET['page']) ? intval($_GET['page']) : 0);
include 'views/livre-or.php';
switch (1) {
	case isset($_SESSION['user']['admin']) && $_SESSION['user']['admin']:
		include 'views/admin.php';
	case isset($_SESSION['user']):
		include 'views/profil.php';
		include 'views/commentaire.php';
	case !isset($_SESSION['user']):
		include 'views/signin.php';
		include 'views/register.php';
	case isset($_SESSION['error']):
		unset($_SESSION['error']);
	case isset($_SESSION['success']):
		unset($_SESSION['success']);
}
include 'views/foot.php';
?>