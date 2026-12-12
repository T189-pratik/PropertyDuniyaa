<?php
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function money($v){return '₹'.number_format((float)$v,0);}
function logged_in(){return !empty($_SESSION['user']);}
function current_user(){return $_SESSION['user']??null;}
function require_login(){if(!logged_in()){$_SESSION['flash']='Please log in to continue.';header('Location: login.php');exit;}}
function csrf_token(){if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf(){if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Invalid request token. Refresh and try again.');}}
function flash($message=null){if($message!==null){$_SESSION['flash']=$message;return;} $m=$_SESSION['flash']??'';unset($_SESSION['flash']);return $m;}
function is_admin(){return logged_in() && (current_user()['role']??'')==='admin';}
function upload_images($pdo,$propertyId,$files){$allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'];$dir=__DIR__.'/../uploads';if(!is_dir($dir))mkdir($dir,0755,true);$count=0;foreach(($files['name']??[]) as $i=>$name){if($count>=8)break;if(($files['error'][$i]??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_OK)continue;$tmp=$files['tmp_name'][$i];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($tmp);if(!isset($allowed[$mime])||filesize($tmp)>5*1024*1024)continue;$filename=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(move_uploaded_file($tmp,$dir.'/'.$filename)){$stmt=$pdo->prepare('INSERT INTO property_images(property_id,image_path) VALUES(?,?)');$stmt->execute([$propertyId,'uploads/'.$filename]);$count++;}}return $count;}
