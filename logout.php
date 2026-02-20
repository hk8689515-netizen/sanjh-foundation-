<?php
require_once __DIR__.'/../server/lib/auth.php';
logout_admin();
redirect('/admin/login.php');
