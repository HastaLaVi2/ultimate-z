<?php
class zPageStarter extends zPage {
    public function _zStarter(array $data=null,$smarty=null) {
        $user=$smarty->getTemplateVars('zUser');$content=$smarty->getTemplateVars('zContent');
        if(!$user || (int)$user->id_rank!==1){http_response_code(403);exit;}
        $languages=(new zTools())->zToolsGetAllLangs();$locales=array();foreach($languages as $l){$locales[$l->iso_code]=$l->name;}
        $locale=$_GET['locale'] ?? $content->language->iso_code;if(!is_string($locale) || !isset($locales[$locale])){http_response_code(400);exit;}
        if(empty($_SESSION['zTranslationsToken'])){$_SESSION['zTranslationsToken']=bin2hex(random_bytes(32));}
        $store=new zTranslationOverrides(zDB::get()->conn);
        if($_SERVER['REQUEST_METHOD']==='POST'){
            try {
                if(!isset($data['token']) || !is_string($data['token']) || !hash_equals($_SESSION['zTranslationsToken'],$data['token'])){http_response_code(403);throw new RuntimeException('XSRF Failure');}
                $action=$data['action'] ?? '';
                if($action==='save'){$store->save($locale,$data['key'] ?? null,$data['value'] ?? null);}
                elseif($action==='reset'){$store->reset($locale,$data['key'] ?? '');}
                elseif($action==='reset-all'){$store->reset($locale);}
                else{throw new InvalidArgumentException('Invalid translation action.');}
                $_SESSION['zTranslationsFlash']='Translation saved.';
                header('Location: '.$content->srcFull['_main'].'_admin/translations/?locale='.rawurlencode($locale));exit;
            }catch(InvalidArgumentException $e){http_response_code(400);$smarty->assign('translationError',$e->getMessage());}
            catch(RuntimeException $e){$smarty->assign('translationError',$e->getMessage());}
        }
        $defaults=zTranslationOverrides::defaults(dirname(__DIR__,3),$locale);$overrides=$store->all($locale);$keys=array_unique(array_merge(array_keys($defaults),array_keys($overrides)));sort($keys,SORT_NATURAL|SORT_FLAG_CASE);$rows=array();
        foreach($keys as $key){$rows[]=array('key'=>$key,'default'=>$defaults[$key] ?? null,'value'=>$overrides[$key] ?? $defaults[$key] ?? $key,'overridden'=>array_key_exists($key,$overrides),'custom'=>!array_key_exists($key,$defaults));}
        $smarty->assign('translationRows',$rows);$smarty->assign('translationLocales',$locales);$smarty->assign('translationLocale',$locale);$smarty->assign('translationToken',$_SESSION['zTranslationsToken']);$smarty->assign('translationFlash',$_SESSION['zTranslationsFlash'] ?? null);unset($_SESSION['zTranslationsFlash']);
    }
}
