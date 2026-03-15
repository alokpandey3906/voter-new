<?php
require_once __DIR__ . '/init.php';

// Clear both voter and admin sessions
session_unset();
session_destroy();

redirect('index.php');
