(function(global){
    'use strict';
    if(global.zNotifications){global.zNotifications.install();return;}
    const config=()=>global.zNotificationConfig;
    function count(value){document.querySelectorAll('[data-z-unread]').forEach(el=>{el.textContent=value>99?'99+':String(value);el.hidden=!value;});}
    function send(data){const c=config();if(!c)return Promise.resolve(null);return fetch(c.url,{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:new URLSearchParams(Object.assign({token:c.token},data))}).then(r=>{if(!r.ok)throw new Error('Notification request failed');return r.json();}).then(r=>{if(r.ok)count(r.unread);return r;});}
    function capture(options){
        if(options.notification===false || options.node || typeof options.text!=='string' || !options.text.trim() || !config())return;
        const level=options.notificationType || (String(options.backgroundColor).toLowerCase()==='#f3616d'?'error':'info');
        const event=global.crypto.randomUUID ? global.crypto.randomUUID() : Date.now().toString(36)+'-'+Math.random().toString(36).slice(2);
        const data={action:'record',event: event,message:options.text.slice(0,1000),level:['success','error','warning','info'].includes(level)?level:'info',source:location.pathname};
        send(data).catch(()=>send(data).catch(()=>{}));
    }
    function install(){
        const original=global.Toastify;if(!config() || !original || original.zHistoryWrapped)return;
        function wrapped(options){
            const toast=original(options),show=toast.showToast;let saved=false;
            toast.showToast=function(){const result=show.apply(this,arguments);if(!saved){saved=true;capture(options || {});}return result;};return toast;
        }
        Object.assign(wrapped,original);wrapped.prototype=original.prototype;wrapped.zHistoryWrapped=true;global.Toastify=wrapped;
        fetch(config().url+'?action=summary',{credentials:'same-origin'}).then(r=>r.ok?r.json():null).then(r=>{if(r && r.ok)count(r.unread);}).catch(()=>{});
    }
    global.zNotifications={install,read:id=>send(Object.assign({action:'read'},id==null?{}:{id})),count};
    global.zNotify=function(message,level,options){return global.Toastify(Object.assign({text:message,duration:3000,notificationType:level || 'info'},options || {})).showToast();};
    install();
})(window);
