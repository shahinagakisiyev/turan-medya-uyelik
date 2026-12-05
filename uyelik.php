<?php
/* ===== TURAN MEDYA · ÜYELİK SİSTEMİ (tek dosya) =====
   Kurulum: 1) Aşağıdaki DB ayarlarını doldurun  2) Dosyayı PHP+MySQL destekli hostinge yükleyin
   3) Aynı klasörde "fotolar" klasörü yazılabilir olsun  4) İlk açılışta ?s=kurulum ile kurucu hesabını oluşturun */
const DB_HOST='localhost',DB_USER='KULLANICI_ADI',DB_PASS='SIFRE',DB_NAME='VERITABANI_ADI';
const SITE_URL='https://turanmedya.xyz';
const ICONS=<<<'J'
{"user":"<circle cx='12' cy='8' r='4'/><path d='M4 21c0-4 4-7 8-7s8 3 8 7'/>","lock":"<rect x='4' y='11' width='16' height='10' rx='2'/><path d='M8 11V7a4 4 0 018 0v4'/>","camera":"<path d='M4 8h3l2-3h6l2 3h3v12H4z'/><circle cx='12' cy='13' r='3.5'/>","shield":"<path d='M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z'/><path d='M9 12l2 2 4-4'/>","crown":"<path d='M3 8l4 4 5-7 5 7 4-4-2 11H5z'/>","check":"<path d='M5 12l5 5 9-10'/>","x":"<path d='M6 6l12 12M18 6L6 18'/>","ban":"<circle cx='12' cy='12' r='9'/><path d='M5.6 5.6l12.8 12.8'/>","trash":"<path d='M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6'/>","search":"<circle cx='11' cy='11' r='7'/><path d='M20 20l-4-4'/>","globe":"<circle cx='12' cy='12' r='9'/><path d='M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18'/>","news":"<rect x='4' y='4' width='16' height='16' rx='2'/><path d='M8 9h8M8 13h8M8 17h5'/>","users":"<circle cx='9' cy='8' r='3.5'/><path d='M2 20c0-3.5 3-6 7-6s7 2.5 7 6'/><path d='M16 5a3.5 3.5 0 010 7M18 14c2.5.7 4 2.7 4 6'/>","logout":"<path d='M10 4H5v16h5M15 8l4 4-4 4M19 12H9'/>","settings":"<circle cx='12' cy='12' r='3'/><path d='M12 2v3M12 19v3M2 12h3M19 12h3M5 5l2 2M17 17l2 2M19 5l-2 2M7 17l-2 2'/>","clock":"<circle cx='12' cy='12' r='9'/><path d='M12 7v5l3 2'/>","back":"<path d='M19 12H5M11 6l-6 6 6 6'/>","arrow":"<path d='M5 12h14M13 6l6 6-6 6'/>","log":"<path d='M5 4h14v16H5zM9 9h6M9 13h6M9 17h3'/>"}
J;
mysqli_report(MYSQLI_REPORT_ERROR|MYSQLI_REPORT_STRICT);
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]);
session_start();
try{$db=new mysqli(DB_HOST,DB_USER,DB_PASS,DB_NAME);$db->set_charset('utf8mb4');}catch(Throwable $x){http_response_code(500);exit('Veritabanına bağlanılamadı. Ayarları kontrol edin.');}
$db->query("CREATE TABLE IF NOT EXISTS kullanicilar(id INT AUTO_INCREMENT PRIMARY KEY,isim VARCHAR(60),soyisim VARCHAR(60),dogum_yili SMALLINT,sehir VARCHAR(60),telefon VARCHAR(25),email VARCHAR(120) UNIQUE,foto VARCHAR(200) DEFAULT '',sifre_hash VARCHAR(255),durum ENUM('beklemede','onaylandi','banli') DEFAULT 'beklemede',rol VARCHAR(12) DEFAULT 'uye',kayit_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP) CHARACTER SET utf8mb4");
$db->query("CREATE TABLE IF NOT EXISTS silme_talepleri(id INT AUTO_INCREMENT PRIMARY KEY,kullanici_id INT,sebep TEXT,durum ENUM('bekliyor','kabul','red') DEFAULT 'bekliyor',talep_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP) CHARACTER SET utf8mb4");

$db->query("CREATE TABLE IF NOT EXISTS gunluk(id INT AUTO_INCREMENT PRIMARY KEY,kim VARCHAR(120),ne VARCHAR(200),zaman TIMESTAMP DEFAULT CURRENT_TIMESTAMP) CHARACTER SET utf8mb4");
function ic($n,$s=18){static $m=null;if(!$m)$m=json_decode(ICONS,true);return "<svg class='i' width='$s' height='$s' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='1.8' stroke-linecap='round' stroke-linejoin='round'>".($m[$n]??'').'</svg>';}
function yk($u){return $u&&in_array($u['rol'],['yonetici','kurucu']);}
function rl($r){return ['uye'=>'Üye','yonetici'=>'Yönetici','kurucu'=>'Kurucu'][$r]??$r;}
function gl($ne){global $me;ex('INSERT INTO gunluk(kim,ne) VALUES(?,?)','ss',$me?$me['isim'].' '.$me['soyisim']:'-',$ne);}
function e($s){return htmlspecialchars((string)$s,ENT_QUOTES,'UTF-8');}
function flash($t,$m){$_SESSION['f'][]=[$t,$m];}
function go($u){header('Location: '.$u);exit;}
function tok(){return $_SESSION['t']??($_SESSION['t']=bin2hex(random_bytes(16)));}
function T(){return '<input type="hidden" name="t" value="'.tok().'">';}
function chk(){if(!hash_equals(tok(),$_POST['t']??'')){flash('hata','Oturum doğrulanamadı. Sayfayı yenileyip tekrar deneyin.');go('?');}}
function q($sql,$t='',...$p){global $db;$s=$db->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();$r=$s->get_result();return $r?$r->fetch_all(MYSQLI_ASSOC):[];}
function one($sql,$t='',...$p){return q($sql,$t,...$p)[0]??null;}
function ex($sql,$t='',...$p){global $db;$s=$db->prepare($sql);if($t)$s->bind_param($t,...$p);$s->execute();return $s->insert_id?:$s->affected_rows;}
function av($u,$c='av'){return !empty($u['foto'])?'<img class="'.$c.'" src="'.e($u['foto']).'" alt="">':'<div class="'.$c.'">'.e(mb_strtoupper(mb_substr($u['isim']??'?',0,1))).'</div>';}
function foto_kaydet($f){
  if(($f['error']??4)!==0||$f['size']>3*1048576)return null;
  $i=@getimagesize($f['tmp_name']);$m=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];
  if(!$i||!isset($m[$i['mime']]))return null;
  if(!is_dir('fotolar'))mkdir('fotolar',0755,true);
  $n='fotolar/'.bin2hex(random_bytes(10)).'.'.$m[$i['mime']];
  return move_uploaded_file($f['tmp_name'],$n)?$n:null;}
function sil_uye($id){$u=one('SELECT foto FROM kullanicilar WHERE id=?','i',$id);if($u&&$u['foto']&&is_file($u['foto']))@unlink($u['foto']);ex('DELETE FROM silme_talepleri WHERE kullanici_id=?','i',$id);ex('DELETE FROM kullanicilar WHERE id=? AND rol<>"kurucu"','i',$id);}
function act($id,$i,$l,$c='',$cf=''){return '<form method="post" style="display:inline" '.($cf?'onsubmit="return confirm(\''.$cf.'\')"':'').'>'.T().'<input type="hidden" name="a" value="k"><input type="hidden" name="id" value="'.(int)$id.'"><input type="hidden" name="islem" value="'.$i.'"><button class="btn sm '.$c.'">'.$l.'</button></form>';}

$me=!empty($_SESSION['uid'])?one('SELECT * FROM kullanicilar WHERE id=?','i',$_SESSION['uid']):null;
if($me&&$me['durum']!=='onaylandi'){$_SESSION[$me['durum']==='banli'?'ban':'bek']=$me['id'];unset($_SESSION['uid']);$me=null;}
$kvar=(int)one('SELECT COUNT(*) c FROM kullanicilar WHERE rol="kurucu"')['c']>0;

if(($_GET['api']??'')==='durum'){header('Content-Type: application/json');$u=!empty($_SESSION['bek'])?one('SELECT durum FROM kullanicilar WHERE id=?','i',$_SESSION['bek']):null;echo json_encode(['d'=>$u['durum']??'yok']);exit;}
if(isset($_GET['cikis'])){session_destroy();session_start();flash('ok','Çıkış yapıldı. Görüşmek üzere!');go('?');}

if($_SERVER['REQUEST_METHOD']==='POST'){
 chk();$a=$_POST['a']??'';$p=fn($k)=>trim($_POST[$k]??'');
 if($a==='kurulum'&&!$kvar){
   $em=filter_var($p('email'),FILTER_VALIDATE_EMAIL);
   if(!$p('isim')||!$p('soyisim')||!$em||strlen($_POST['sifre']??'')<8){flash('hata','Tüm alanları doldurun, şifre en az 8 karakter olsun.');go('?s=kurulum');}
   ex("INSERT INTO kullanicilar(isim,soyisim,email,sifre_hash,durum,rol,dogum_yili,sehir,telefon) VALUES(?,?,?,?, 'onaylandi','kurucu',0,'','')",'ssss',$p('isim'),$p('soyisim'),$em,password_hash($_POST['sifre'],PASSWORD_DEFAULT));
   flash('ok','Kurucu hesabı oluşturuldu. Giriş yapabilirsiniz.');go('?s=kurucu');}
 if($a==='kayit'){
   $em=filter_var($p('email'),FILTER_VALIDATE_EMAIL);$tel=preg_replace('/\D/','',$p('telefon'));$yil=(int)$p('dogum_yili');$s1=$_POST['sifre']??'';
   $er=null;
   if(!$p('isim')||!$p('soyisim')||!$p('sehir')||!$tel||!$em)$er='Tüm zorunlu alanları doldurun.';
   elseif($yil<1920||$yil>(int)date('Y')-10)$er='Doğum yılı geçersiz.';
   elseif(strlen($s1)<8)$er='Şifre en az 8 karakter olmalı.';
   elseif($s1!==($_POST['sifre2']??''))$er='Şifreler eşleşmiyor.';
   elseif(one('SELECT id FROM kullanicilar WHERE email=?','s',$em))$er='Bu e-posta ile zaten bir hesap var.';
   elseif(!($fy=foto_kaydet($_FILES['foto']??[])))$er='Fotoğraf yüklenemedi (JPG, PNG veya WEBP, en fazla 3 MB).';
   if($er){flash('hata',$er);go('?s=uyeol');}
   $id=ex('INSERT INTO kullanicilar(isim,soyisim,dogum_yili,sehir,telefon,email,foto,sifre_hash) VALUES(?,?,?,?,?,?,?,?)','ssisssss',$p('isim'),$p('soyisim'),$yil,$p('sehir'),$p('ulke').$tel,$em,$fy,password_hash($s1,PASSWORD_DEFAULT));
   $_SESSION['bek']=$id;flash('ok','Başvurunuz alındı. Onay bekleniyor.');go('?s=bekleme');}
 if($a==='giris'){
   if(($_SESSION['fail'][0]??0)>=5&&time()-($_SESSION['fail'][1]??0)<60){flash('hata','Çok fazla deneme. Bir dakika bekleyin.');go('?');}
   $u=one('SELECT * FROM kullanicilar WHERE email=?','s',$p('email'));$k=!empty($_POST['k']);
   if(!$u||!password_verify($_POST['sifre']??'',$u['sifre_hash'])||($k&&!yk($u))){$_SESSION['fail']=[($_SESSION['fail'][0]??0)+1,time()];flash('hata','E-posta veya şifre hatalı.');go($k?'?s=kurucu':'?s=giris');}
   unset($_SESSION['fail']);
   if($u['durum']==='banli'){$_SESSION['ban']=$u['id'];go('?s=banlandi');}
   if($u['durum']==='beklemede'){$_SESSION['bek']=$u['id'];go('?s=bekleme');}
   session_regenerate_id(true);$_SESSION['uid']=$u['id'];flash('ok','Hoş geldin, '.$u['isim'].'!');go(yk($u)?'?s=panel':'?s=profil');}
 if($me&&$a==='profil'){
   $em=filter_var($p('email'),FILTER_VALIDATE_EMAIL);$yil=(int)$p('dogum_yili');$tel=preg_replace('/\D/','',$p('telefon'));
   $d=one('SELECT id FROM kullanicilar WHERE email=? AND id<>?','si',$em?:'',$me['id']);
   if(!$p('isim')||!$p('soyisim')||!$p('sehir')||!$tel||!$em||$yil<1920||$d){flash('hata','Bilgileri kontrol edin (e-posta başka hesapta kullanılıyor olabilir).');go('?s=profil');}
   ex('UPDATE kullanicilar SET isim=?,soyisim=?,sehir=?,dogum_yili=?,telefon=?,email=? WHERE id=?','sssissi',$p('isim'),$p('soyisim'),$p('sehir'),$yil,$p('ulke').$tel,$em,$me['id']);
   if(!empty($_FILES['foto']['name'])){if($fy=foto_kaydet($_FILES['foto'])){if($me['foto']&&is_file($me['foto']))@unlink($me['foto']);ex('UPDATE kullanicilar SET foto=? WHERE id=?','si',$fy,$me['id']);}else flash('hata','Fotoğraf yüklenemedi.');}
   flash('ok','Profil güncellendi.');go('?s=profil');}
 if($me&&$a==='sifre'){
   if(!password_verify($_POST['eski']??'',$me['sifre_hash']))flash('hata','Mevcut şifre yanlış.');
   elseif(strlen($_POST['yeni']??'')<8||$_POST['yeni']!==($_POST['yeni2']??''))flash('hata','Yeni şifre en az 8 karakter olmalı ve eşleşmeli.');
   else{ex('UPDATE kullanicilar SET sifre_hash=? WHERE id=?','si',password_hash($_POST['yeni'],PASSWORD_DEFAULT),$me['id']);flash('ok','Şifre değiştirildi.');}
   go('?s=profil');}
 if($me&&$a==='silme'){
   if(!$p('sebep'))flash('hata','Lütfen bir neden yazın.');
   elseif(one("SELECT id FROM silme_talepleri WHERE kullanici_id=? AND durum='bekliyor'",'i',$me['id']))flash('hata','Zaten bekleyen bir talebiniz var.');
   else{ex('INSERT INTO silme_talepleri(kullanici_id,sebep) VALUES(?,?)','is',$me['id'],$p('sebep'));flash('ok','Silme talebiniz iletildi.');}
   go('?s=profil');}
 if(yk($me)&&$a==='k'){
   $kur=$me['rol']==='kurucu';$id=(int)($_POST['id']??0);$i=$_POST['islem']??'';$h=one('SELECT * FROM kullanicilar WHERE id=?','i',$id);
   $dok=$h&&$h['id']!=$me['id']&&$h['rol']!=='kurucu'&&($kur||$h['rol']==='uye');
   if($kur&&$i==='silme_kabul'){$tl=one('SELECT kullanici_id FROM silme_talepleri WHERE id=?','i',$id);if($tl){sil_uye($tl['kullanici_id']);gl('Silme talebini onayladı (üye #'.$tl['kullanici_id'].')');flash('ok','Hesap silindi.');}}
   elseif($kur&&$i==='silme_red'){ex("UPDATE silme_talepleri SET durum='red' WHERE id=?",'i',$id);gl('Silme talebini reddetti');flash('ok','Talep reddedildi.');}
   elseif($dok){$ad=$h['isim'].' '.$h['soyisim'];
     if($i==='onayla'){ex("UPDATE kullanicilar SET durum='onaylandi' WHERE id=?",'i',$id);gl('Onayladı: '.$ad);flash('ok','Üye onaylandı.');}
     elseif($i==='reddet'&&$h['durum']==='beklemede'){sil_uye($id);gl('Başvuruyu reddetti: '.$ad);flash('ok','Başvuru reddedildi.');}
     elseif($i==='banla'){ex("UPDATE kullanicilar SET durum='banli' WHERE id=?",'i',$id);gl('Banladı: '.$ad);flash('ok','Üye banlandı.');}
     elseif($i==='banac'){ex("UPDATE kullanicilar SET durum='onaylandi' WHERE id=?",'i',$id);gl('Banı kaldırdı: '.$ad);flash('ok','Ban kaldırıldı.');}
     elseif($kur&&$i==='sil'){sil_uye($id);gl('Üyeyi sildi: '.$ad);flash('ok','Üye silindi.');}
     elseif($kur&&$i==='rol'&&in_array($_POST['rol']??'',['uye','yonetici'])){ex('UPDATE kullanicilar SET rol=? WHERE id=?','si',$_POST['rol'],$id);gl($ad.' rolü: '.rl($_POST['rol']));flash('ok','Rol güncellendi.');}
   }else flash('hata','Bu işlem için yetkiniz yok.');
   go('?s=panel');}
 go('?');
}

$s=$_GET['s']??'ana';
function head($t){?><!DOCTYPE html><html lang="tr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($t)?> · Turan Medya</title><style>
:root{--n:#0b1f4b;--n2:#071436;--b:#2f7bff;--l:#4aa3ff;--m:#9fb2d8;--ok:#22c58b;--er:#ff5a6a}
*{box-sizing:border-box;margin:0;padding:0}
body{font:15px/1.55 system-ui,'Segoe UI',Roboto,sans-serif;color:#fff;min-height:100vh;overflow-x:hidden;background:radial-gradient(1100px 700px at 85% -10%,#18378a,transparent 60%),radial-gradient(900px 600px at -10% 110%,#0d2a66,transparent 55%),var(--n2)}
body::before{content:'';position:fixed;inset:0;pointer-events:none;background-image:linear-gradient(rgba(74,163,255,.05) 1px,transparent 1px),linear-gradient(90deg,rgba(74,163,255,.05) 1px,transparent 1px);background-size:46px 46px}
.orb{position:fixed;border-radius:50%;filter:blur(80px);opacity:.33;pointer-events:none;animation:fl 14s ease-in-out infinite}.o1{width:380px;height:380px;background:var(--b);top:-110px;right:-90px}.o2{width:300px;height:300px;background:var(--l);bottom:-90px;left:-70px;animation-delay:-6s}
@keyframes fl{50%{transform:translate(30px,40px) scale(1.12)}}
header{position:sticky;top:0;z-index:20;backdrop-filter:blur(14px);background:rgba(7,20,54,.72);border-bottom:1px solid rgba(74,163,255,.2)}
.hw{max-width:1100px;margin:auto;padding:10px 16px;display:flex;align-items:center;gap:12px}
.br{display:flex;align-items:center;gap:10px;font-weight:800;letter-spacing:3px;color:#fff;text-decoration:none}.br img{width:44px;height:44px;border-radius:12px;box-shadow:0 0 0 2px rgba(74,163,255,.45),0 6px 20px rgba(47,123,255,.4)}.br small{display:block;font-size:9px;letter-spacing:2px;color:var(--l);font-weight:500}
.sp{flex:1}.chip{display:flex;align-items:center;gap:8px;font-size:13px;color:var(--m)}
main{max-width:1100px;margin:auto;padding:26px 16px 70px;position:relative}
.card{background:linear-gradient(160deg,rgba(255,255,255,.11),rgba(255,255,255,.04));border:1px solid rgba(255,255,255,.13);border-radius:22px;padding:26px;box-shadow:0 22px 60px rgba(0,0,0,.35),inset 0 1px 0 rgba(255,255,255,.14);backdrop-filter:blur(16px);animation:up .6s cubic-bezier(.2,.8,.2,1) both}
.nar{max-width:520px;margin:18px auto}@keyframes up{from{opacity:0;transform:translateY(24px)}to{opacity:1;transform:none}}
h1{font-size:clamp(30px,7vw,52px);line-height:1.08;font-weight:800}h2{font-size:22px;margin-bottom:4px}h3{font-size:15px;margin:0 0 10px}
.grad{background:linear-gradient(90deg,#fff,var(--l));-webkit-background-clip:text;background-clip:text;color:transparent}.mut{color:var(--m)}
.btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:13px 22px;border:0;border-radius:14px;font-weight:700;font-size:14px;font-family:inherit;color:#fff;cursor:pointer;text-decoration:none;background:linear-gradient(135deg,var(--b),var(--l));box-shadow:0 10px 26px rgba(47,123,255,.45),inset 0 1px 0 rgba(255,255,255,.3);position:relative;overflow:hidden;transition:transform .2s,box-shadow .2s;width:100%;margin-top:8px}
.btn:hover{transform:translateY(-3px);box-shadow:0 16px 34px rgba(47,123,255,.6)}.btn:active{transform:scale(.97)}
.btn::after{content:'';position:absolute;top:0;left:-120%;width:55%;height:100%;background:linear-gradient(100deg,transparent,rgba(255,255,255,.38),transparent);transition:left .6s}.btn:hover::after{left:140%}
.btn.g{background:rgba(255,255,255,.08);box-shadow:inset 0 0 0 1px rgba(255,255,255,.2)}.btn.d{background:linear-gradient(135deg,#e5384e,#ff6b7a);box-shadow:0 8px 22px rgba(229,56,78,.4)}.btn.ok{background:linear-gradient(135deg,#12a56f,#35d9a0);box-shadow:0 8px 22px rgba(18,165,111,.4)}.btn.sm{width:auto;padding:8px 14px;font-size:12px;border-radius:10px;margin:3px 2px 0}
label{display:block;font-size:12px;color:var(--m);margin:12px 0 5px;letter-spacing:.5px;font-weight:600}
input,select,textarea{width:100%;padding:13px 14px;border-radius:12px;border:1px solid rgba(255,255,255,.15);background:rgba(4,12,34,.55);color:#fff;font-size:15px;font-family:inherit;transition:.25s}
input:focus,select:focus,textarea:focus{outline:0;border-color:var(--l);box-shadow:0 0 0 4px rgba(74,163,255,.2)}select option{color:#000}
.row{display:grid;gap:12px;grid-template-columns:1fr 1fr}@media(max-width:560px){.row{grid-template-columns:1fr}}.tel{display:grid;grid-template-columns:110px 1fr;gap:8px}
.av{width:46px;height:46px;border-radius:50%;object-fit:cover;background:linear-gradient(135deg,var(--b),var(--l));display:flex;align-items:center;justify-content:center;font-weight:800;flex:none;box-shadow:0 0 0 2px rgba(74,163,255,.5)}.av.lg{width:120px;height:120px;font-size:44px;margin:0 auto;box-shadow:0 0 0 3px rgba(74,163,255,.6),0 14px 36px rgba(47,123,255,.45)}
.hero{display:grid;gap:26px;align-items:center;margin:24px 0 34px}@media(min-width:860px){.hero{grid-template-columns:1.2fr 1fr}}
.feat{display:grid;gap:14px;grid-template-columns:repeat(auto-fit,minmax(220px,1fr))}.feat .card{padding:20px;animation-delay:var(--d)}.fi{width:48px;height:48px;border-radius:14px;display:flex;align-items:center;justify-content:center;margin-bottom:10px;color:#fff;background:linear-gradient(135deg,rgba(47,123,255,.45),rgba(74,163,255,.12));box-shadow:inset 0 1px 0 rgba(255,255,255,.25)}
.pill{display:inline-block;padding:4px 12px;border-radius:99px;font-size:11px;font-weight:700;background:rgba(74,163,255,.18);color:var(--l);border:1px solid rgba(74,163,255,.35)}.pill.ok{background:rgba(34,197,139,.15);color:var(--ok);border-color:rgba(34,197,139,.4)}.pill.er{background:rgba(255,90,106,.15);color:var(--er);border-color:rgba(255,90,106,.4)}.pill.k{background:rgba(255,200,60,.15);color:#ffc83c;border-color:rgba(255,200,60,.4)}
.prog{display:flex;gap:6px;margin:14px 0 6px}.prog i{flex:1;height:5px;border-radius:9px;background:rgba(255,255,255,.12);transition:.4s}.prog i.on{background:linear-gradient(90deg,var(--b),var(--l));box-shadow:0 0 12px rgba(74,163,255,.6)}
.stp{display:none}.stp.on{display:block;animation:up .45s both}
.st{display:grid;gap:12px;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));margin:16px 0}.st div{background:rgba(255,255,255,.07);border-radius:16px;padding:14px;text-align:center}.st b{display:block;font-size:28px;color:var(--l)}
.tabs{display:flex;gap:8px;flex-wrap:wrap;margin:10px 0}.tabs button{width:auto;margin:0}.pn{display:none}.pn.on{display:block}
.uk{display:flex;gap:12px;align-items:center;flex-wrap:wrap;padding:14px;margin:10px 0;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.1);border-radius:16px;transition:.25s}.uk:hover{border-color:rgba(74,163,255,.5);transform:translateY(-2px)}.uk .in{flex:1;min-width:200px}.uk small{color:var(--m)}
.sol{margin-left:auto}
#toasts{position:fixed;top:78px;right:14px;z-index:99;display:grid;gap:8px;max-width:360px}
.ts{padding:13px 16px;border-radius:14px;backdrop-filter:blur(14px);background:rgba(11,31,75,.92);border:1px solid rgba(74,163,255,.4);box-shadow:0 12px 34px rgba(0,0,0,.4);animation:up .35s both;display:flex;gap:10px;align-items:center;font-size:14px}.ts.hata{border-color:rgba(255,90,106,.6)}.ts.ok{border-color:rgba(34,197,139,.6)}
.spin{width:64px;height:64px;border-radius:50%;margin:10px auto 16px;border:4px solid rgba(255,255,255,.12);border-top-color:var(--l);animation:sp 1s linear infinite}@keyframes sp{to{transform:rotate(360deg)}}
.md{display:none;position:fixed;inset:0;z-index:60;background:rgba(2,8,26,.7);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:16px}
a.l{color:var(--l)}footer{text-align:center;color:var(--m);font-size:12px;margin-top:30px}
.bigic{width:76px;height:76px;margin:0 auto 12px;border-radius:24px;display:flex;align-items:center;justify-content:center;color:#fff;background:linear-gradient(135deg,rgba(47,123,255,.5),rgba(74,163,255,.15));box-shadow:0 14px 34px rgba(47,123,255,.35),inset 0 1px 0 rgba(255,255,255,.25)}
svg.i{vertical-align:-3px;margin-right:7px;flex:none}.btn svg.i:only-child,.sm svg.i:only-child{margin:0}.pill svg.i{margin-right:4px}.orbit{width:100%;max-width:340px;display:block;margin:auto}.rot{transform-origin:160px 160px;animation:sp 36s linear infinite}
.ts::before{content:'';width:9px;height:9px;border-radius:50%;background:var(--l);flex:none}.ts.ok::before{background:var(--ok)}.ts.hata::before{background:var(--er)}
.st div svg.i{display:block;margin:0 auto 6px;color:var(--l)}table.lg{width:100%;border-collapse:collapse;font-size:13px}table.lg td{padding:9px 6px;border-bottom:1px solid rgba(255,255,255,.08)}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style></head><body><div class="orb o1"></div><div class="orb o2"></div><div id="toasts"></div>
<header><div class="hw"><a class="br" href="?"><img src="<?=e(SITE_URL)?>/logo.png" alt="" onerror="this.style.display='none'"><span>TURAN MEDYA<small>ÜYELİK</small></span></a><span class="sp"></span>
<?php global $me;if($me){?><span class="chip"><?=av($me)?><span><?=e($me['isim'])?></span></span><?php if(yk($me))echo '<a class="btn sm" href="?s=panel">'.ic('settings',15).'Panel</a>';?><a class="btn sm g" href="?cikis=1"><?=ic('logout',15)?>Çıkış</a><?php }?><a class="btn sm g" href="<?=e(SITE_URL)?>"><?=ic('back',15)?>Siteye dön</a></div></header><main><?php }
function foot(){?></main><footer>© <?=date('Y')?> Turan Medya · Türk Dünyasının Medyası</footer>
<script>
function toast(t,m){var d=document.createElement('div');d.className='ts '+t;d.textContent=(t=='hata'?'':'')+m;document.getElementById('toasts').appendChild(d);setTimeout(function(){d.remove()},5200)}
<?php foreach($_SESSION['f']??[] as $f)echo 'toast('.json_encode($f[0]).','.json_encode($f[1]).');';unset($_SESSION['f']);?>
</script></body></html><?php }

switch($s){
case 'ana':if($me)go(yk($me)?'?s=panel':'?s=profil');head('Üyelik');?>
<section class="hero"><div><span class="pill"><?=ic('globe',14)?>Türk Dünyasının Medyası</span><h1 style="margin:14px 0"><span class="grad">Turan Medya</span> ailesine katılın</h1><p class="mut" style="font-size:17px;max-width:520px">Üye olun; Türk dünyasından haberleri, gündemi ve analizleri topluluğumuzla birlikte takip edin.</p>
<div style="display:flex;gap:10px;flex-wrap:wrap;max-width:440px;margin-top:20px"><a class="btn" href="?s=uyeol"><?=ic('user')?>Üye ol</a><a class="btn g" href="?s=giris"><?=ic('lock')?>Giriş yap</a></div></div>
<div class="card" style="padding:14px"><svg viewBox="0 0 320 320" class="orbit"><defs><radialGradient id="gg"><stop offset="0" stop-color="#6bb6ff"/><stop offset="1" stop-color="#2f7bff"/></radialGradient></defs><g fill="none" stroke="#4aa3ff"><circle cx="160" cy="160" r="62" stroke-opacity=".55"/><circle cx="160" cy="160" r="108" stroke-opacity=".35" stroke-dasharray="3 8"/><circle cx="160" cy="160" r="150" stroke-opacity=".2"/></g><g class="rot"><circle cx="268" cy="160" r="8" fill="#4aa3ff"/><circle cx="84" cy="66" r="6" fill="#fff"/><circle cx="84" cy="254" r="9" fill="#2f7bff"/><circle cx="160" cy="10" r="5" fill="#6bb6ff"/></g><circle cx="160" cy="160" r="46" fill="url(#gg)"/><text x="160" y="171" text-anchor="middle" font-size="34" font-weight="800" fill="#fff" font-family="system-ui">TM</text></svg></div></section>
<div class="feat"><div class="card" style="--d:.1s"><div class="fi"><?=ic('news',24)?></div><h3>Güncel haberler</h3><p class="mut">Her kategoriden günlük içerik.</p></div><div class="card" style="--d:.2s"><div class="fi"><?=ic('users',24)?></div><h3>Topluluk</h3><p class="mut">Ortak değerlerde buluşan üyeler.</p></div><div class="card" style="--d:.3s"><div class="fi"><?=ic('shield',24)?></div><h3>Güvenli hesap</h3><p class="mut">Şifreniz şifrelenerek saklanır.</p></div></div>
<p class="mut" style="text-align:center;margin-top:26px"><a class="l" href="?s=kurucu">Yönetici girişi</a></p><?php foot();break;

case 'uyeol':if($me)go('?s=profil');head('Üye Ol');?>
<div class="card nar"><h2 class="grad">Üye Ol</h2><p class="mut" id="sa">Adım 1/3 · Kişisel bilgiler</p><div class="prog"><i class="on"></i><i></i><i></i></div>
<form method="post" enctype="multipart/form-data" id="kf"><?=T()?><input type="hidden" name="a" value="kayit">
<div class="stp on"><div class="row"><div><label>İsim</label><input name="isim" required></div><div><label>Soyisim</label><input name="soyisim" required></div></div><div class="row"><div><label>Doğum yılı</label><input name="dogum_yili" type="number" min="1920" max="<?=date('Y')-10?>" required></div><div><label>Şehir</label><input name="sehir" required></div></div></div>
<div class="stp"><label>Telefon</label><div class="tel"><select name="ulke"><option value="+90">🇹🇷 +90</option><option value="+994">🇦🇿 +994</option><option value="+7">🇰🇿 +7</option><option value="+998">🇺🇿 +998</option><option value="+996">🇰🇬 +996</option><option value="+993">🇹🇲 +993</option><option value="+49">🇩🇪 +49</option><option value="+44">🇬🇧 +44</option><option value="+1">🇺🇸 +1</option></select><input name="telefon" inputmode="tel" placeholder="5XX XXX XX XX" required></div>
<label>E-posta (giriş için kullanılır)</label><input name="email" type="email" required><label>Şifre (en az 8 karakter)</label><input name="sifre" type="password" minlength="8" required><label>Şifre tekrar</label><input name="sifre2" type="password" required></div>
<div class="stp"><label>Profil fotoğrafı</label><div style="text-align:center;margin:10px 0"><div class="av lg" id="pv" onclick="document.getElementById('fi').click()" style="cursor:pointer"><?=ic('camera',40)?></div></div><input type="file" id="fi" name="foto" accept="image/jpeg,image/png,image/webp" required>
<label style="display:flex;gap:10px;align-items:flex-start;margin-top:16px"><input type="checkbox" required style="width:20px;margin-top:2px"><span>Bilgilerimin doğru olduğunu, site kurallarına uyacağımı ve hesabımın yönetici onayına tabi olduğunu kabul ediyorum.</span></label></div>
<div style="display:flex;gap:10px"><button type="button" class="btn g" id="gb" style="display:none">← Geri</button><button type="button" class="btn" id="ib">İleri →</button></div></form>
<p class="mut" style="text-align:center;margin-top:14px">Hesabın var mı? <a class="l" href="?s=giris">Giriş yap</a></p></div>
<script>var st=0,S=document.querySelectorAll('.stp'),P=document.querySelectorAll('.prog i'),ib=document.getElementById('ib'),gb=document.getElementById('gb');
function show(){S.forEach(function(x,i){x.classList.toggle('on',i==st)});P.forEach(function(x,i){x.classList.toggle('on',i<=st)});document.getElementById('sa').textContent='Adım '+(st+1)+'/3 · '+['Kişisel bilgiler','İletişim ve şifre','Fotoğraf ve onay'][st];gb.style.display=st?'':'none';ib.textContent=st==2?'Başvuruyu gönder':'İleri →'}
ib.onclick=function(){var ok=true;S[st].querySelectorAll('input,select').forEach(function(i){if(!i.checkValidity()){i.reportValidity();ok=false}});if(!ok)return;
if(st==1){var f=document.getElementById('kf');if(f.sifre.value!==f.sifre2.value){toast('hata','Şifreler eşleşmiyor.');return}}
if(st<2){st++;show()}else{ib.disabled=true;ib.textContent='⏳ Gönderiliyor…';document.getElementById('kf').submit()}};
gb.onclick=function(){st--;show()};
document.getElementById('fi').onchange=function(){var f=this.files[0];if(!f)return;if(f.size>3145728){toast('hata','Fotoğraf en fazla 3 MB olmalı.');this.value='';return}var r=new FileReader();r.onload=function(e){var p=document.getElementById('pv');p.innerHTML='';p.style.background='url('+e.target.result+') center/cover'};r.readAsDataURL(f)};</script><?php foot();break;

case 'giris':case 'kurucu':if($me)go('?');$k=$s==='kurucu';head($k?'Yönetici':'Giriş');
if($k&&!$kvar){echo '<div class="card nar"><h2 class="grad">İlk kurulum</h2><p class="mut">Henüz kurucu hesabı yok. <a class="l" href="?s=kurulum">Kurucu hesabı oluştur →</a></p></div>';foot();break;}?>
<div class="card nar" style="text-align:center"><div class="bigic"><?=ic($k?'shield':'lock',34)?></div><h2 class="grad"><?=$k?'Yönetici girişi':'Giriş yap'?></h2><p class="mut" style="margin-bottom:6px">Turan Medya hesabınla devam et</p>
<form method="post" style="text-align:left"><?=T()?><input type="hidden" name="a" value="giris"><?php if($k)echo '<input type="hidden" name="k" value="1">';?><label>E-posta</label><input name="email" type="email" required autocomplete="username"><label>Şifre</label><input name="sifre" type="password" required autocomplete="current-password"><button class="btn" style="margin-top:18px">Giriş yap</button></form>
<?php if(!$k)echo '<p class="mut" style="margin-top:14px">Hesabın yok mu? <a class="l" href="?s=uyeol">Üye ol</a></p>';?></div><?php foot();break;

case 'kurulum':if($kvar)go('?');head('Kurulum');?>
<div class="card nar"><h2 class="grad">Kurucu hesabı</h2><p class="mut">Bu sayfa yalnızca ilk kurulumda açılır.</p><form method="post"><?=T()?><input type="hidden" name="a" value="kurulum"><div class="row"><div><label>İsim</label><input name="isim" required></div><div><label>Soyisim</label><input name="soyisim" required></div></div><label>E-posta</label><input name="email" type="email" required><label>Şifre (en az 8 karakter)</label><input name="sifre" type="password" minlength="8" required><button class="btn">Kurucu hesabını oluştur</button></form></div><?php foot();break;

case 'bekleme':
 if(empty($_SESSION['bek']))go('?');$u=one('SELECT * FROM kullanicilar WHERE id=?','i',$_SESSION['bek']);if(!$u){unset($_SESSION['bek']);go('?');}
 if($u['durum']==='onaylandi'){session_regenerate_id(true);$_SESSION['uid']=$u['id'];unset($_SESSION['bek']);flash('ok','Hesabınız onaylandı!');go('?s=profil');}
 if($u['durum']==='banli'){$_SESSION['ban']=$u['id'];unset($_SESSION['bek']);go('?s=banlandi');}
 head('Onay bekleniyor');?>
<div class="card nar" style="text-align:center"><div class="spin"></div><h2 class="grad">Onay bekleniyor</h2><p class="mut">Başvurunuz inceleniyor. Onaylandığında bu sayfa otomatik yenilenir.</p>
<div class="uk" style="text-align:left;margin-top:18px"><?=av($u)?><div class="in"><b><?=e($u['isim'].' '.$u['soyisim'])?></b><br><small>Başvuru: <?=e($u['kayit_tarihi'])?></small></div><span class="pill k">Beklemede</span></div><a class="btn g" href="?">Ana sayfa</a></div>
<script>setInterval(function(){fetch('?api=durum').then(function(r){return r.json()}).then(function(d){if(d.d!='beklemede')location.href='?s=bekleme'})},6000)</script><?php foot();break;

case 'banlandi':$u=!empty($_SESSION['ban'])?one('SELECT isim,soyisim FROM kullanicilar WHERE id=? AND durum=?','is',$_SESSION['ban'],'banli'):null;if(!$u)go('?');head('Hesap askıda');?>
<div class="card nar" style="text-align:center"><div class="bigic" style="color:#ff6b7a"><?=ic('ban',34)?></div><h2 class="grad">Hesap askıya alındı</h2><p class="mut" style="margin:8px 0 14px"><?=e($u['isim'].' '.$u['soyisim'])?>, hesabınız yönetici tarafından kısıtlanmıştır. Lütfen Turan Medya yönetimi ile iletişime geçin.</p><a class="btn g" href="?cikis=1">Ana sayfaya dön</a></div><?php foot();break;

case 'profil':if(!$me)go('?s=giris');head('Profilim');
$bt=one("SELECT id FROM silme_talepleri WHERE kullanici_id=? AND durum='bekliyor'",'i',$me['id']);
$ul='+90';$tn=$me['telefon'];foreach(['+994','+998','+996','+993','+90','+49','+44','+7','+1'] as $c)if(strpos($tn,$c)===0){$ul=$c;$tn=substr($tn,strlen($c));break;}?>
<div class="card" style="text-align:center"><?=av($me,'av lg')?><h2 style="margin-top:14px"><?=e($me['isim'].' '.$me['soyisim'])?></h2><span class="pill <?=$me['rol']==='kurucu'?'k':''?>"><?=rl($me['rol'])?></span> <span class="pill ok">Onaylı üye</span><p class="mut" style="margin-top:8px">Üyelik: <?=e(date('d.m.Y',strtotime($me['kayit_tarihi'])))?></p><?php if(yk($me))echo '<a class="btn sm" href="?s=panel">'.ic('settings',15).'Yönetim paneli</a>';?></div>
<div class="row" style="margin-top:16px;align-items:start"><div class="card"><h3><?=ic('user',17)?>Bilgilerim</h3><form method="post" enctype="multipart/form-data"><?=T()?><input type="hidden" name="a" value="profil">
<div class="row"><div><label>İsim</label><input name="isim" value="<?=e($me['isim'])?>" required></div><div><label>Soyisim</label><input name="soyisim" value="<?=e($me['soyisim'])?>" required></div></div>
<div class="row"><div><label>Doğum yılı</label><input name="dogum_yili" type="number" value="<?=e($me['dogum_yili'])?>" required></div><div><label>Şehir</label><input name="sehir" value="<?=e($me['sehir'])?>" required></div></div>
<label>Telefon</label><div class="tel"><select name="ulke"><?php foreach(['+90'=>'🇹🇷','+994'=>'🇦🇿','+7'=>'🇰🇿','+998'=>'🇺🇿','+996'=>'🇰🇬','+993'=>'🇹🇲','+49'=>'🇩🇪','+44'=>'🇬🇧','+1'=>'🇺🇸'] as $k=>$f)echo '<option value="'.$k.'"'.($k==$ul?' selected':'').'>'.$f.' '.$k.'</option>';?></select><input name="telefon" value="<?=e($tn)?>" required></div>
<label>E-posta</label><input name="email" type="email" value="<?=e($me['email'])?>" required><label>Fotoğrafı değiştir (isteğe bağlı)</label><input type="file" name="foto" accept="image/jpeg,image/png,image/webp"><button class="btn">Kaydet</button></form></div>
<div><div class="card"><h3><?=ic('lock',17)?>Şifre değiştir</h3><form method="post"><?=T()?><input type="hidden" name="a" value="sifre"><label>Mevcut şifre</label><input name="eski" type="password" required><label>Yeni şifre</label><input name="yeni" type="password" minlength="8" required><label>Yeni şifre tekrar</label><input name="yeni2" type="password" required><button class="btn">Şifreyi güncelle</button></form></div>
<?php if($me['rol']!=='kurucu'){?><div class="card" style="margin-top:16px"><h3><?=ic('trash',17)?>Hesabı sil</h3><p class="mut">Silme talebiniz yönetici onayıyla işlenir.</p><?=$bt?'<span class="pill k">Talebiniz inceleniyor</span>':'<button class="btn d" onclick="document.getElementById(\'md\').style.display=\'flex\'">Silme talebi oluştur</button>'?></div><?php }?></div></div>
<div class="md" id="md"><div class="card nar" style="width:100%"><h3>Hesap silme talebi</h3><form method="post"><?=T()?><input type="hidden" name="a" value="silme"><textarea name="sebep" rows="4" placeholder="Neden silmek istiyorsunuz?" required></textarea><div style="display:flex;gap:10px"><button type="button" class="btn g" onclick="document.getElementById('md').style.display='none'">Vazgeç</button><button class="btn d">Talebi gönder</button></div></form></div></div><?php foot();break;

case 'panel':if(!yk($me))go('?s=kurucu');head('Yönetim paneli');$kur=$me['rol']==='kurucu';
function ukart($u,$kur){global $me;$b=$u['durum']==='banli';$k=$u['rol']==='kurucu';
 $o='<div class="uk" data-s="'.e(mb_strtolower($u['isim'].' '.$u['soyisim'].' '.$u['email'].' '.$u['sehir'])).'">'.av($u).'<div class="in"><b>'.e($u['isim'].' '.$u['soyisim']).'</b> <span class="pill '.($k?'k':'').'">'.rl($u['rol']).'</span> '.($b?'<span class="pill er">Banlı</span>':'<span class="pill ok">Aktif</span>').'<br><small>'.e($u['email']).' · '.e($u['telefon']).' · '.e($u['sehir']).'</small></div>';
 if($u['id']!=$me['id']&&!$k&&($kur||$u['rol']==='uye')){$o.='<div class="sol">'.($b?act($u['id'],'banac',ic('check',14).'Banı aç','ok'):act($u['id'],'banla',ic('ban',14).'Banla','d','Üye banlansın mı?'));
  if($kur)$o.='<form method="post" style="display:inline-flex;gap:4px">'.T().'<input type="hidden" name="a" value="k"><input type="hidden" name="id" value="'.(int)$u['id'].'"><input type="hidden" name="islem" value="rol"><select name="rol" style="width:auto;padding:7px"><option value="uye"'.($u['rol']==='uye'?' selected':'').'>Üye</option><option value="yonetici"'.($u['rol']==='yonetici'?' selected':'').'>Yönetici</option></select><button class="btn sm g">Rolü kaydet</button></form>'.act($u['id'],'sil',ic('trash',14),'d','Üye kalıcı olarak silinsin mi?');
  $o.='</div>';}
 return $o.'</div>';}
$bek=q("SELECT * FROM kullanicilar WHERE durum='beklemede' ORDER BY id");
$ml=q("SELECT * FROM kullanicilar WHERE durum<>'beklemede' AND rol='uye' ORDER BY id DESC");
$yn=$kur?q("SELECT * FROM kullanicilar WHERE rol IN ('yonetici','kurucu') ORDER BY rol DESC,id"):[];
$sl=$kur?q("SELECT s.*,k.isim,k.soyisim FROM silme_talepleri s JOIN kullanicilar k ON k.id=s.kullanici_id WHERE s.durum='bekliyor' ORDER BY s.id"):[];
$gk=$kur?q('SELECT * FROM gunluk ORDER BY id DESC LIMIT 60'):[];
$nb=count(array_filter($ml,fn($x)=>$x['durum']==='banli'));
$tb=[['p1','Bekleyenler ('.count($bek).')',1],['p2','Üyeler',1],['p4','Yöneticiler',$kur],['p3','Silme talepleri ('.count($sl).')',$kur],['p5','İşlem günlüğü',$kur]];?>
<div class="card"><h2 class="grad"><?=ic($kur?'crown':'shield',24)?><?=$kur?'Kurucu paneli':'Yönetici paneli'?></h2><p class="mut">Hoş geldin, <?=e($me['isim'])?>.<?=$kur?' Tüm yetkiler sende: rol verme, silme, günlük.':' Yetkilerin: başvuruları onaylama/reddetme ve üyeleri banlama.'?></p>
<div class="st"><div><?=ic('users',22)?><b><?=count($ml)+count($bek)?></b>Üye</div><div><?=ic('clock',22)?><b><?=count($bek)?></b>Bekleyen</div><div><?=ic('ban',22)?><b><?=$nb?></b>Banlı</div><?php if($kur)echo '<div>'.ic('trash',22).'<b>'.count($sl).'</b>Silme talebi</div>';?></div>
<div class="tabs"><?php foreach($tb as $n=>$t)if($t[2])echo '<button class="btn sm'.($n?' g':'').'" data-p="'.$t[0].'">'.e($t[1]).'</button>';?></div>
<div class="pn on" id="p1"><?php foreach($bek as $u){?><div class="uk"><?=av($u)?><div class="in"><b><?=e($u['isim'].' '.$u['soyisim'])?></b><br><small><?=e($u['email'])?> · <?=e($u['telefon'])?> · <?=e($u['sehir'])?> · <?=e($u['dogum_yili'])?></small></div><div class="sol"><?=act($u['id'],'onayla',ic('check',14).'Onayla','ok')?><?=act($u['id'],'reddet',ic('x',14).'Reddet','d','Başvuru silinsin mi?')?></div></div><?php } if(!$bek)echo '<p class="mut" style="padding:14px">Bekleyen başvuru yok.</p>';?></div>
<div class="pn" id="p2"><input id="ara" placeholder="Üye ara: isim, e-posta, şehir" style="margin:6px 0"><?php foreach($ml as $u)echo ukart($u,$kur);if(!$ml)echo '<p class="mut" style="padding:14px">Henüz üye yok.</p>';?></div>
<?php if($kur){?><div class="pn" id="p4"><?php foreach($yn as $u)echo ukart($u,$kur);?><p class="mut" style="padding:10px">Yönetici yapmak için Üyeler sekmesinde rolü "Yönetici" seçin.</p></div>
<div class="pn" id="p3"><?php foreach($sl as $t){?><div class="uk"><div class="in"><b><?=e($t['isim'].' '.$t['soyisim'])?></b> <small><?=e($t['talep_tarihi'])?></small><br><span class="mut"><?=nl2br(e($t['sebep']))?></span></div><div class="sol"><?=act($t['id'],'silme_kabul',ic('trash',14).'Hesabı sil','d','Hesap kalıcı olarak silinsin mi?')?><?=act($t['id'],'silme_red','Reddet','g')?></div></div><?php } if(!$sl)echo '<p class="mut" style="padding:14px">Bekleyen silme talebi yok.</p>';?></div>
<div class="pn" id="p5"><table class="lg"><?php foreach($gk as $g)echo '<tr><td class="mut">'.e($g['zaman']).'</td><td><b>'.e($g['kim']).'</b></td><td>'.e($g['ne']).'</td></tr>';?></table><?php if(!$gk)echo '<p class="mut" style="padding:14px">Henüz işlem yok.</p>';?></div><?php }?></div>
<script>document.querySelectorAll('.tabs button').forEach(function(b){b.onclick=function(){document.querySelectorAll('.tabs button').forEach(function(x){x.classList.add('g')});b.classList.remove('g');document.querySelectorAll('.pn').forEach(function(x){x.classList.toggle('on',x.id==b.dataset.p)})}});
document.getElementById('ara').oninput=function(){var v=this.value.toLowerCase();document.querySelectorAll('#p2 .uk').forEach(function(x){x.style.display=x.dataset.s.indexOf(v)>-1?'':'none'})}</script><?php foot();break;

default:go('?');}
