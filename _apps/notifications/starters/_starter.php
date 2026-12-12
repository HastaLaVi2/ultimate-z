<?php
class zPageStarter extends zPage {
    public function _zStarter(array $data=null,$smarty=null) {
        $user=$smarty->getTemplateVars('zUser');
        if(!$user || !in_array((int)$user->id_rank,array(1,2),true)){http_response_code(403);exit;}
        $store=new zNotifications(zDB::get()->conn);
        $json=function($value,$status=200){while(ob_get_level()){ob_end_clean();}http_response_code($status);header('Content-Type: application/json; charset=utf-8');header('Cache-Control: no-store');echo json_encode($value,JSON_UNESCAPED_UNICODE);exit;};
        if(($_GET['action'] ?? '')==='summary'){$json(array('ok'=>true,'unread'=>$store->unread($user->id)));}
        if($_SERVER['REQUEST_METHOD']==='POST'){
            if(!isset($data['token']) || !is_string($data['token']) || !hash_equals($_SESSION['zNotificationsToken'] ?? '',$data['token'])){$json(array('ok'=>false,'error'=>'XSRF Failure'),403);}
            try{
                $action=$data['action'] ?? '';
                if($action==='record'){
                    $minute=(int)floor(time()/60);$rate=$_SESSION['zNotificationRate'] ?? array($minute,0);
                    if($rate[0]!==$minute){$rate=array($minute,0);}if($rate[1]>=60){$json(array('ok'=>false,'error'=>'Rate limit'),429);}$rate[1]++;$_SESSION['zNotificationRate']=$rate;
                    $store->record($user->id,$data['message'] ?? '',$data['level'] ?? 'info',$data['source'] ?? '',$data['event'] ?? null);
                } elseif($action==='read') {
                    $id=$data['id'] ?? null;if($id!==null && (!is_scalar($id) || !ctype_digit((string)$id))){throw new InvalidArgumentException('Invalid notification.');}$store->read($user->id,$id===null?null:(int)$id);
                }else{throw new InvalidArgumentException('Invalid notification action.');}
                $json(array('ok'=>true,'unread'=>$store->unread($user->id)));
            }catch(InvalidArgumentException $e){$json(array('ok'=>false,'error'=>$e->getMessage()),400);}
        }
        $page=max(1,(int)($_GET['page'] ?? 1));$total=$store->total($user->id);$page=min($page,max(1,(int)ceil($total/50)));
        $smarty->assign('notifications',$store->history($user->id,$page));$smarty->assign('notificationPage',$page);$smarty->assign('notificationPages',max(1,(int)ceil($total/50)));$smarty->assign('notificationUnread',$store->unread($user->id));
    }
}
