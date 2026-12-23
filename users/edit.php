<?php
require_once __DIR__ . '/../includes/init.php';
crud_form(module_config('users'), (int) ($_GET['id'] ?? 0));
