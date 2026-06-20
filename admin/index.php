<?php
// admin/index.php
// Redirect to dashboard, ensure user is authenticated.

require_once __DIR__ . '/includes/header.php';
checkAuth(); // from includes/auth.php

// If you want index.php to show dashboard content inline, replace with include 'dashboard.php';
header("Location: dashboard.php");
exit();
