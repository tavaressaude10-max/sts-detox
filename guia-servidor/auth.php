<?php
declare(strict_types=1);
$state=__DIR__.'/estado';
$hash=trim((string)@file_get_contents($state.'/senha.hash'));
if(!str_starts_with($hash,'$argon2id$'))stop(503);
ini_set('session.use_strict_mode','1');
ini_set('session.use_only_cookies','1');
ini_set('session.gc_maxlifetime','14400');
session_save_path($state.'/sessions');
session_name('STSGuiaGeral');
session_set_cookie_params(['lifetime'=>14400,'path'=>BASE,'secure'=>!LOCAL,'httponly'=>true,'samesite'=>'Lax']);
session_cache_limiter('');
if(isset($_COOKIE[session_name()])&&!session_start())stop(503);
$epoch=hash('sha256',$hash);
$allowed=($_SESSION['ate']??0)>time()&&hash_equals($epoch,$_SESSION['versao']??'');
$msg='';
if($method==='POST'){
 if(($_SERVER['HTTP_ORIGIN']??'')!==ORIGIN)stop(403);
 if($rel==='sair'){
  if(session_status()===PHP_SESSION_ACTIVE){$_SESSION=[];session_destroy();}
  setcookie(session_name(),'',time()-3600,BASE,'',!LOCAL,true);
  go(BASE);
 }
 if(!in_array($rel,['index.html','manual-duplo.html','manual-simples.html'],true))stop(403);
 $pw=$_POST['senha']??'';
 if(!is_string($pw)||strlen($pw)>128)stop(400);
 $fp=fopen($state.'/limite','c+');
 if(!$fp||!flock($fp,LOCK_EX))stop(503);
 $now=time();
 $past=json_decode(stream_get_contents($fp)?:'[]',true,512,JSON_THROW_ON_ERROR);
 $past=array_filter($past,fn($v)=>$v[0]>$now-300);
 $ip=hash_hmac('sha256',$_SERVER['REMOTE_ADDR'],$hash);
 if(count($past)>=90||count(array_filter($past,fn($v)=>$v[1]===$ip))>=8){
  header('Retry-After: 300');stop(429,'Aguarde cinco minutos e tente novamente.');
 }
 $ok=password_verify($pw,$hash);
 unset($pw,$_POST['senha']);
 if(!$ok)$past[]=[$now,$ip];
 rewind($fp);ftruncate($fp,0);fwrite($fp,json_encode(array_values($past)));fclose($fp);
 if($ok){
  if(session_status()!==PHP_SESSION_ACTIVE&&!session_start())stop(503);
  if(!session_regenerate_id(true))stop(503);
  $_SESSION=['ate'=>time()+14400,'versao'=>$epoch];
  session_write_close();go(BASE.$dest);
 }
 $allowed=false;
 $msg='<p role="alert">Senha incorreta. Confira e tente novamente.</p>';
}
if(session_status()===PHP_SESSION_ACTIVE)session_write_close();
if(!$allowed){
 $entry=$rel==='index.html'&&in_array($method,['GET','HEAD'],true);
 http_response_code($entry?200:401);
 if($entry)header('Content-Type: text/html; charset=UTF-8');
 if(!str_ends_with($rel,'.html')||$method==='HEAD')exit;
 showPage('<form method="post" class="card" action="'.BASE.$dest.'">'.$msg.pwd('senha','Senha de acesso').'<button class="button">Entrar</button></form>');
}
$leave='<form method="post" action="'.BASE.'sair"><button style="background:none;border:none;font:inherit;color:inherit;cursor:pointer">Sair</button></form>';
