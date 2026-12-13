{extends file="_main.tpl"}
{block name="zContent"}
<div class="whiteBack rad-big pad-24 text4 zFont-md">
    <h4 class="top-0">{zThis z="Notification history"}</h4>
    <p>{zThis z="Your notifications are saved here."}<span class="z-notification-unread" data-z-unread{if !$notificationUnread} hidden{/if}>{$notificationUnread}</span></p>
    <button type="button" class="zButton secondary" data-notification-read="all">{zThis z="Mark all as read"}</button>
</div>
<div class="z-notification-list text4 zFont-md">
{foreach $notifications as $notification}
    <article class="z-notification{if !$notification.read_at} is-unread{/if}" data-level="{$notification.level|escape}">
        <div class="z-notification-meta"><strong>{$zThis->value($notification.level)|escape}</strong><time>{$notification.created_at|escape}</time><span>{if $notification.read_at}{zThis z="Read"}{else}{zThis z="Unread"}{/if}</span></div>
        <p>{$notification.message|escape}</p>
        <div class="z-notification-actions">
            {if $notification.source}<a href="{$notification.source|escape}" class="zButton secondary">{zThis z="Open source page"}</a>{/if}
            {if !$notification.read_at}<button type="button" class="zButton ghost" data-notification-read="{$notification.id_notification}">{zThis z="Mark as read"}</button>{/if}
        </div>
    </article>
{foreachelse}<div class="whiteBack rad-big pad-24">{zThis z="No notifications yet."}</div>{/foreach}
</div>
<div class="top-20 text4 zFont-md">
{if $notificationPage > 1}<a class="zButton secondary" href="?page={$notificationPage-1}">{zThis z="Previous"}</a>{/if}
<span>{$notificationPage} / {$notificationPages}</span>
{if $notificationPage < $notificationPages}<a class="zButton secondary" href="?page={$notificationPage+1}">{zThis z="Next"}</a>{/if}
</div>
{/block}
{block name="zBottom" append}
<script>{literal}
function zPageJSNotificationHistory() {
    $("[data-notification-read]").off("click.history").on("click.history",function(){
        var id=this.getAttribute('data-notification-read');this.disabled=true;
        zNotifications.read(id==='all'?null:id).then(function(){updatePage(location.href);}).catch(function(){updatePage(location.href);});
    });
}
{/literal}</script>
{/block}
