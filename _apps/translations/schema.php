<?php
return array('zTranslationOverrides' => "
    locale varchar(16) CHARACTER SET ascii NOT NULL,
    translation_key varchar(190) COLLATE utf8mb4_bin NOT NULL,
    value text NOT NULL,
    updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (locale,translation_key)");
