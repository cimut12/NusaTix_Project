<?php
if(session_status()===PHP_SESSION_NONE) session_start();
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function rupiah($n){return 'Rp '.number_format((float)$n,0,',','.');}
function wajibAdmin(){if(empty($_SESSION['admin_id'])){header('Location: login.php');exit;}}
function go($u){header('Location: '.$u);exit;}
