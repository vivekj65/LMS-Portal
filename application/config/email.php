<?php

defined('BASEPATH') OR exit('No direct script access allowed');

$config['protocol'] = 'smtp';
$config['smtp_host'] = 'apmosys.icewarpcloud.in';  // SMTP server address
#$config['smtp_user'] = 'mohamed.owais@apmosys.com';  // SMTP username
#$config['smtp_pass'] = '';  // SMTP password
$config['smtp_user'] = 'mohamed.owais@apmosys.com';  // SMTP username
$config['smtp_pass'] = 'Owais@1998';  // SMTP password
$config['smtp_port'] = 587;  // SMTP port
$config['smtp_crypto'] = 'tls';  // Encryption: 'tls' or 'ssl'
$config['mailtype'] = 'html';  // Type of email: 'text' or 'html'
$config['charset'] = 'utf-8';  // Character set
$config['wordwrap'] = TRUE;  // Enable word-wrap
$config['newline'] = "\r\n";  // Newline character (use "\r\n" to comply with RFC 822)
?>






