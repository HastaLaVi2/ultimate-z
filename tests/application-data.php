<?php
/** Isolated persistence checks; no installed-site data is touched. */
foreach(array('UZ_TEST_HOST','UZ_TEST_USER','UZ_TEST_PASSWORD') as $key){if(getenv($key)===false){fwrite(STDERR,"Set database test credentials.\n");exit(2);}}
require dirname(__DIR__).'/_apps/notifications/classes/zNotifications.php';
require dirname(__DIR__).'/_apps/translations/classes/zTranslationOverrides.php';
$conn=new mysqli(getenv('UZ_TEST_HOST'),getenv('UZ_TEST_USER'),getenv('UZ_TEST_PASSWORD'));
$name='uz_data_test_'.bin2hex(random_bytes(5));$conn->query('CREATE DATABASE `'.$name.'`');$conn->select_db($name);$conn->set_charset('utf8mb4');
function verify($condition,$message){if(!$condition){throw new Exception($message);}}
try {
 foreach(array('notifications','translations') as $app){foreach(require dirname(__DIR__).'/_apps/'.$app.'/schema.php' as $table=>$columns){$conn->query('CREATE TABLE '.$table.' ('.$columns.') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci');}}
 $n=new zNotifications($conn);$n->record(1,'Saved','success','/_admin/pages/','event_test_123');$n->record(1,'Saved','success','/_admin/pages/','event_test_123');$n->record(2,'Private','error','','event_test_234');
 verify($n->total(1)===1 && $n->total(2)===1 && $n->unread(1)===1,'Notification isolation or deduplication failed');
 $other=$n->history(2)[0]['id_notification'];$n->read(1,$other);verify($n->unread(2)===1,'Another recipient was modified');$n->read(1);verify($n->unread(1)===0,'Mark read failed');
 $n->record(1,"x' OR 1=1 --",'info');verify($n->history(1,1,1)[0]['message']==="x' OR 1=1 --",'Message binding failed');
 foreach(array('//evil.test','/\\evil.test','/page?token=secret') as $source){try{$n->record(1,'unsafe','info',$source);throw new Exception('Unsafe source accepted');}catch(InvalidArgumentException $e){}}
 $t=new zTranslationOverrides($conn);$defaults=array('Hello'=>'Hello','iso_code'=>'tr');$t->save('tr','Hello','Merhaba');$t->save('tr','New Key','Yeni değer');$t->save('en','Hello','Hi');
 verify($t->merge('tr',$defaults)===array('Hello'=>'Merhaba','iso_code'=>'tr','New Key'=>'Yeni değer'),'Override merge failed');verify($t->all('en')['Hello']==='Hi','Locale isolation failed');
 $t->save('tr',"Quote's key",'');verify($t->all('tr')["Quote's key"]==='','Empty value lost');$t->reset('tr','Hello');verify($t->merge('tr',$defaults)['Hello']==='Hello','Default restore failed');$t->reset('tr');verify(!$t->all('tr') && $t->all('en'),'Language reset affected other language');
 try{$t->save('tr','iso_code','en');throw new Exception('Routing metadata editable');}catch(InvalidArgumentException $e){}
 $file=tempnam(sys_get_temp_dir(),'uz-literals');file_put_contents($file,'<?php file_put_contents(__DIR__."/UNSAFE", "bad"); $lang["Hello"] = "Don\'t execute"; $lang["Dynamic"] = time();');
 try{verify(zTranslationOverrides::literals($file)===array('Hello'=>"Don't execute"),'Literal parsing failed');}finally{unlink($file);}
 verify(isset(zTranslationOverrides::defaults(dirname(__DIR__),'tr')['Notifications']),'PHP defaults unavailable');
 echo "Notification ownership, deduplication, read state, pagination and safe messages; translation locale overrides, resets and non-executing defaults passed\n";
}finally{$conn->query('DROP DATABASE `'.$name.'`');}
