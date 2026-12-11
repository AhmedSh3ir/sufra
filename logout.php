<?php
/** تسجيل الخروج وحذف الجلسة */
require_once __DIR__ . '/includes/functions.php';

$_SESSION = array();
session_destroy();

session_start();
flash('success', t('You are signed out.', 'خروجت من الحساب.'));
redirect('index.php');
