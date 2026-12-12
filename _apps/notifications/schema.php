<?php
return array('zNotifications' => "
    id_notification bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY,
    id_user int NOT NULL,
    event_id varchar(64) CHARACTER SET ascii NOT NULL,
    level varchar(16) NOT NULL,
    message text NOT NULL,
    source varchar(500) NOT NULL DEFAULT '',
    created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    read_at datetime NULL,
    UNIQUE KEY recipient_event (id_user,event_id),
    KEY recipient_history (id_user,id_notification),
    KEY recipient_unread (id_user,read_at)");
