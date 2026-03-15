<?php
require_once __DIR__ . '/init.php';

// Unified login page handles both voter and admin roles.
redirect('login.php?role=admin');
