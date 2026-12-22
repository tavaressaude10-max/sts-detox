<?php
declare(strict_types=1);
ini_set('display_errors','0');ini_set('zend.exception_ignore_args','1');
const BASE='/guia-do-cliente/';const ORIGIN='https://www.stsdetox.com.br';const LOCAL=false;umask(0077);
date_default_timezone_set('America/Sao_Paulo');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header('X-Robots-Tag: noindex, nofollow, noarchive');
header('Cache-Control: private, no-store, max-age=0');
header('X-LiteSpeed-Cache-Control: no-cache');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('X-Frame-Options: SAMEORIGIN');
header("Content-Security-Policy: frame-ancestors 'self'; base-uri 'self'; form-action 'self'");
function stop(int $code,string $text=''):never{http_response_code($code);exit($text);}
function go(string $to):never{header('Location: '.$to,true,303);exit;}
if(($_SERVER['HTTP_HOST']??'')==='stsdetox.com.br')go(ORIGIN.explode('?',$_SERVER['REQUEST_URI'])[0]);
if(($_SERVER['HTTP_HOST']??'')!==parse_url(ORIGIN,PHP_URL_HOST).(LOCAL?':'.parse_url(ORIGIN,PHP_URL_PORT):''))stop(403);
if(!LOCAL&&(empty($_SERVER['HTTPS'])||$_SERVER['HTTPS']==='off'))go(ORIGIN.BASE);
function pwd(string $id,string $label):string{
 return '<label for="'.$id.'">'.$label.'</label><div class="secret"><input id="'.$id.'" type="password" name="'.$id.'" required autocomplete="current-password" maxlength="128" spellcheck="false" autocapitalize="none"><button type="button" aria-controls="'.$id.'" aria-pressed="false" aria-label="Mostrar '.$label.'">Mostrar</button></div>';
}
$url=rawurldecode(explode('?',$_SERVER['REQUEST_URI'])[0]);
if(!preg_match('~^/[A-Za-z0-9._/-]*$~D',$url)||str_contains($url,'..')||str_contains($url,'//'))stop(404);
if($url===rtrim(BASE,'/'))go(BASE);
if($url!=='/'&&!str_starts_with($url,BASE))stop(404);
$rel=substr($url,strlen(BASE));
if(str_ends_with($url,'/'))$rel.='index.html';
$dest=in_array($rel,['manual-simples.html','manual-duplo.html'],true)?$rel:'';
function sharing():string{
 $url=ORIGIN.BASE;
 $image=$url.'previa-bioequilibrio-duplo';
 $description='Manuais, vídeos demonstrativos, livros e orientações de utilização.';
 return '<meta name="description" content="'.$description.'">'
 .'<meta property="og:title" content="Guia Completo do Cliente STS">'
 .'<meta property="og:description" content="'.$description.'">'
 .'<meta property="og:type" content="website"><meta property="og:locale" content="pt_BR">'
 .'<meta property="og:url" content="'.$url.'">'
 .'<meta property="og:image" content="'.$image.'"><meta property="og:image:secure_url" content="'.$image.'">'
 .'<meta property="og:image:type" content="image/jpeg"><meta property="og:image:width" content="1254"><meta property="og:image:height" content="1254">'
 .'<meta property="og:image:alt" content="DETOX IÔNICO BIOEQUILÍBRIO de dois atendimentos">';
}
function showPage($markup):never{
 global $isAdmin,$url;
 $gate=$url!=='/'&&!($isAdmin??false);
 $title=($isAdmin??false)?'PAINEL STS · CLIENTES':'GUIA COMPLETO DO CLIENTE STS';
 header('Content-Type: text/html; charset=UTF-8');
 echo '<!doctype html><html lang="pt-BR"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Guia Completo do Cliente STS</title>'.sharing().'<link rel="stylesheet" href="'.BASE.'style.css"><style>.access{max-width:940px;margin:auto;padding:clamp(20px,5vw,60px)}.access h1{font-size:clamp(1.8rem,4vw,3rem)}.access input{font:inherit;display:block;padding:14px;border:1px solid #998351;border-radius:8px;width:min(100%,340px);margin:12px 0 16px}.access aside{margin-top:36px;border-top:1px solid #b29b64;padding-top:20px}.access p{line-height:1.6}.access .model-grid{margin:22px auto}.access .button{cursor:pointer;color:white;background:#073d31;border:2px solid #c4a051;border-radius:30px;text-align:center;white-space:normal}.access .model-photo{height:clamp(190px,31vw,320px);aspect-ratio:auto}.access .model-photo img{height:100%;width:100%;object-fit:contain}.card{display:block;padding:clamp(16px,4vw,30px);background:white;border:1px solid #d7dfd7;margin:20px 0;border-radius:16px;text-decoration:none;overflow-wrap:anywhere}.access form.card{max-width:530px}.access .card input{width:100%;min-width:0;font-size:16px;box-sizing:border-box}.access .secret{display:flex;align-items:center;gap:10px}.secret button{flex:0 0 auto;white-space:nowrap;border:0;color:#074534;background:#f0f4ef;border-radius:10px;min-height:46px;padding:8px 12px}.actions,.entry{display:flex;align-items:center;flex-wrap:wrap;gap:10px}.actions form{margin:0}.access .button{margin:4px 0;padding:12px 17px;font-size:15px}.entry{justify-content:space-between}.access .light{background:white;color:#073d31}.access .danger{background:#803c32}.note{padding:16px;background:#fff5da;color:#693c19;border-left:4px solid #aa873c}.access .entry strong{min-width:0}.access label{font-weight:600}.gate{max-width:620px}.gate>h1,.gate>.eyebrow{text-align:center;text-wrap:balance}.gate>h1{font-size:clamp(1.65rem,4vw,2.55rem);letter-spacing:-.025em;line-height:1.13}.gate form.card{margin:24px auto;border-top:3px solid #b09451;box-shadow:0 10px 34px #073d310c}.gate .secret{margin:6px 0 18px;gap:0;border:1px solid #a6b8ac;border-radius:10px;overflow:hidden}.gate form.card .secret input{margin:0;border:0;flex:1;background:white}.gate .secret:focus-within{outline:2px solid #997930}.gate .secret button{margin-right:4px;background:#f2f6f2;font-size:14px;min-height:42px}.gate .button{width:100%;min-height:48px}.gate aside{margin:24px auto;max-width:530px}.gate aside p{font-size:.94rem}.gate aside h2{font-size:1.55rem}.gate label{font-size:1rem}.gate input{color:#073d31}.access :focus-visible{outline:2px solid #91752d;outline-offset:2px}@media(max-width:480px){.access.gate{padding:22px 16px}.gate form.card{padding:18px}.gate .secret button{padding:6px 10px}}</style></head><main class="access'.($gate?' gate':'').'"><p class="eyebrow">STS · BIOEQUILÍBRIO</p><h1>'.$title.'</h1>'.$markup.(($isAdmin??false)?'':'<aside><h2>Segurança</h2><p>Faça as conexões com o aparelho desligado e fora da tomada. Confira a compatibilidade dos acessórios e mantenha as conexões elétricas secas.</p><p>O uso exige atenção às contraindicações e condições individuais. Consulte as orientações completas antes da utilização. Em caso de dúvida relacionada à saúde, procure um profissional habilitado.</p></aside>').'</main><script>document.querySelectorAll(".secret button").forEach(b=>{let el=document.getElementById(b.getAttribute("aria-controls"));b.onclick=()=>{let on=el.type==="password"; el.type=on?"text":"password";b.textContent=on?"Ocultar":"Mostrar";b.setAttribute("aria-pressed",String(on));b.setAttribute("aria-label",b.textContent+" "+el.labels[0].textContent)}})</script></html>';exit;
}
$root=realpath(__DIR__.'/guia');if(!$root)stop(503);$root.=DIRECTORY_SEPARATOR;
if($url==='/'){
 preg_match_all('~<a class="model-photo[^>]*>.*?</a>~s',file_get_contents($root.'index.html'),$photos);
 showPage('<div class="model-grid">'.str_replace(['href="','src="'],['href="'.BASE,'src="'.BASE],implode('',$photos[0])).'</div><a class="button" href="'.BASE.'">ACESSAR O GUIA COMPLETO DO CLIENTE STS</a>');
}
if(str_starts_with($rel,"livros/")||str_starts_with($rel,"admin/"))stop(404);
if($rel==="previa-bioequilibrio-duplo"){$rel="assets/bioequilibrio-duplo.jpg";header("Cache-Control: public, max-age=600, no-transform");}elseif($rel==="assets/bioequilibrio-duplo.jpg")stop(404);
$method=$_SERVER['REQUEST_METHOD'];
if(!in_array($rel,['assets/bioequilibrio-duplo.jpg','style.css','guia-assets/aparelho.jpg','assets/modelo-duplo-frente.png'],true))require __DIR__.'/auth.php';
if(!in_array($method,['GET','HEAD'],true))stop(405);
$file=realpath($root.$rel);
if(!$file||!str_starts_with($file,$root)||!is_file($file))stop(404);
$mime=['html'=>'text/html; charset=UTF-8','js'=>'application/javascript','css'=>'text/css','mp4'=>'video/mp4','mp3'=>'audio/mpeg','pdf'=>'application/pdf','png'=>'image/png','jpg'=>'image/jpeg','jpeg'=>'image/jpeg','webp'=>'image/webp','svg'=>'image/svg+xml','woff'=>'font/woff','woff2'=>'font/woff2','ttf'=>'font/ttf','json'=>'application/json'];
header('Content-Type: '.($mime[pathinfo($file,PATHINFO_EXTENSION)]??'application/octet-stream'));
if($rel==='index.html'&&$method==='GET'){
 echo preg_replace_callback('~<nav class="top-nav".*?</nav>~s',fn($m)=>str_replace('</nav>',$leave.'</nav>',$m[0]),preg_replace('~<meta name="description"[^>]*>(?:<meta property="og:[^>]*>)+~',sharing(),file_get_contents($file),1),1);
 exit;
}
$size=filesize($file);$start=0;$end=$size-1;header('Accept-Ranges: bytes');
if(isset($_SERVER['HTTP_RANGE'])){
 if(!preg_match('/^bytes=(\d*)-(\d*)$/D',$_SERVER['HTTP_RANGE'],$m)||($m[1]===''&&$m[2]===''))stop(416);
 if($m[1]==='')$start=max(0,$size-(int)$m[2]);
 else{$start=(int)$m[1];if($m[2]!=='')$end=min($end,(int)$m[2]);}
 if($start>$end){header("Content-Range: bytes */$size");stop(416);}
 http_response_code(206);header("Content-Range: bytes $start-$end/$size");
}
$left=$end-$start+1;header('Content-Length: '.$left);
if($method==='HEAD')exit;
$fd=fopen($file,'rb');fseek($fd,$start);
while($left>0&&!feof($fd)&&!connection_aborted()){$chunk=fread($fd,min($left,131072));if($chunk==='')break;echo $chunk;$left-=strlen($chunk);}
fclose($fd);
