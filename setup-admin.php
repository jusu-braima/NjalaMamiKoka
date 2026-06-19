<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';
$message='';$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $key=(string)($_POST['setup_key']??'');$expected=(string)$config['app']['setup_key'];
    if($expected==='change-this-before-use'||!hash_equals($expected,$key)){$error='The private setup key is invalid or has not been configured.';}
    else{
        $name=clean($_POST['name']??'',120);$email=strtolower(clean($_POST['email']??'',190));$phone=clean($_POST['phone']??'',40);$password=(string)($_POST['password']??'');
        if(mb_strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||mb_strlen($phone)<8||strlen($password)<12){$error='Use valid details and a password of at least 12 characters.';}
        else{try{$existing=one('SELECT id FROM users WHERE email=? OR phone=?',[$email,$phone]);if($existing){query("UPDATE users SET name=?,email=?,phone=?,password_hash=?,role='admin',status='active' WHERE id=?",[$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$existing['id']]);$message='The existing account is now an administrator.';}else{query("INSERT INTO users(name,email,phone,password_hash,role,status) VALUES(?,?,?,?,'admin','active')",[$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT)]);$message='The first administrator was created successfully.';} }catch(Throwable $e){error_log($e->__toString());$error='Administrator setup failed. Check the database configuration.';}}
    }
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Administrator setup — Njala MamiKoKa</title><link rel="stylesheet" href="assets/styles.css"></head><body><main class="wrap content-section"><div class="panel" style="max-width:640px;margin:3rem auto"><span class="overline">Private setup</span><h1>Create an administrator</h1><p>Use this once, then delete or rename <code>setup-admin.php</code> from the production server.</p><?php if($message):?><p class="status accepted"><?=htmlspecialchars($message)?></p><?php endif?><?php if($error):?><p class="status cancelled"><?=htmlspecialchars($error)?></p><?php endif?><form method="post" class="form-stack"><label>Private setup key<input type="password" name="setup_key" required></label><label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Phone<input name="phone" required></label><label>Strong password<input type="password" name="password" minlength="12" required></label><button class="button primary">Create or upgrade administrator</button></form><p><a href="./">Return to application</a></p></div></main></body></html>
