<?php
require_once dirname(__DIR__).'/includes/functions.php';unset($_SESSION['user']);session_regenerate_id(true);redirect('/');
