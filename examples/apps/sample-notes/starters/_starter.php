<?php
class zPageStarter extends zPage {
    public function _zStarter(array $data = null, $zSmarty = null) {
        $zSmarty->assign('sampleMessage', 'This page and its controller are loaded from the application folder.');
    }
}
