<?php
/** Recipient-scoped notifications, also usable by server-side application events. */
class zNotifications {
    private $conn;
    public function __construct($conn) { $this->conn=$conn; }
    public function record($user,$message,$level='info',$source='',$event=null) {
        if((int)$user<1 || !is_string($message) || trim($message)==='' || strlen($message)>4000 || !mb_check_encoding($message,'UTF-8') || !in_array($level,array('success','error','warning','info'),true)) { throw new InvalidArgumentException('Invalid notification.'); }
        if(!is_string($source) || strpos($source,'\\')!==false || strlen($source)>500 || ($source!=='' && (!preg_match('~^/(?!/)[^\x00-\x20<>?#]*$~uD',$source)))) { throw new InvalidArgumentException('Invalid notification source.'); }
        $event=$event ?? bin2hex(random_bytes(16));
        if(!is_string($event) || !preg_match('/^[A-Za-z0-9_-]{8,64}$/D',$event)){throw new InvalidArgumentException('Invalid notification event.');}
        $stmt=$this->conn->prepare('INSERT IGNORE INTO zNotifications (id_user,event_id,level,message,source) VALUES (?,?,?,?,?)');
        $stmt->bind_param('issss',$user,$event,$level,$message,$source);$stmt->execute();$stmt->close();
    }
    public function unread($user) {
        $stmt=$this->conn->prepare('SELECT COUNT(*) AS n FROM zNotifications WHERE id_user=? AND read_at IS NULL');$stmt->bind_param('i',$user);$stmt->execute();$n=(int)$stmt->get_result()->fetch_assoc()['n'];$stmt->close();return $n;
    }
    public function history($user,$page=1,$per=50) {
        $per=max(1,min(100,(int)$per));$offset=(max(1,(int)$page)-1)*$per;
        $stmt=$this->conn->prepare('SELECT * FROM zNotifications WHERE id_user=? ORDER BY id_notification DESC LIMIT ? OFFSET ?');$stmt->bind_param('iii',$user,$per,$offset);$stmt->execute();$rows=$stmt->get_result()->fetch_all(MYSQLI_ASSOC);$stmt->close();return $rows;
    }
    public function total($user) {
        $stmt=$this->conn->prepare('SELECT COUNT(*) AS n FROM zNotifications WHERE id_user=?');$stmt->bind_param('i',$user);$stmt->execute();$n=(int)$stmt->get_result()->fetch_assoc()['n'];$stmt->close();return $n;
    }
    public function read($user,$id=null) {
        $stmt=$this->conn->prepare('UPDATE zNotifications SET read_at=COALESCE(read_at,NOW()) WHERE id_user=?'.($id===null?'':' AND id_notification=?'));
        if($id===null){$stmt->bind_param('i',$user);}else{$stmt->bind_param('ii',$user,$id);}$stmt->execute();$stmt->close();
    }
}
