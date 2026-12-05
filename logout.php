<?php
require 'includes/auth.php';
check_csrf();
session_destroy();
redirect('login.php');