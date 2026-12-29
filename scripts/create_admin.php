<?php
// Run from CLI only: php scripts/create_admin.php admin@example.com "LongPassword!"
if (PHP_SAPI !== 'cli') { http_response_code(403); exit("CLI only\n"); }
require_once dirname(__DIR__).'/includes/functions.php';
$email=strtolower(trim($argv[1]??''));$password=$argv[2]??'';
if(!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<12){fwrite(STDERR,"Usage: php scripts/create_admin.php valid@email.com \"PasswordAtLeast12\"\n");exit(1);}
$s=db()->prepare('INSERT INTO admins(email,password_hash) VALUES(?,?)');
try{$s->execute([$email,password_hash($password,PASSWORD_DEFAULT)]);echo "Admin created: $email\n";}catch(PDOException){fwrite(STDERR,"Could not create admin. Email may already exist.\n");exit(1);}
