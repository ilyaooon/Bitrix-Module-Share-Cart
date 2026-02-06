<? 
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);
?>

<button id="show-popup-share-cart"><?= htmlspecialchars_decode(strip_tags($arParams['BUTTON_TEXT'], '<b><br><i><span>')) ?></button>

<div id="popup-overlay" class="popup-overlay hidden"></div>

<div id="popup-window" class="popup hidden">
    <div class="popup-header">
        <span class="popup-title"><?= htmlspecialchars_decode(strip_tags($arParams['POPUP_TITLE'], '<b><br><i><span>')) ?></span>
        <button class="popup-close" id="close-popup">×</button>
    </div>
    <div class="popup-content">
        <p><?= htmlspecialchars_decode(strip_tags($arParams['POPUP_DESCRIPTION'], '<b><br><i><span>')) ?></p>
        <div class="share-link-container">
            <input type="text" id="share-cart-link" value="" readonly>
            <button id="copy-link-button"><?= GetMessage('SHARE_CART_COPY_BUTTON') ?></button>
        </div>
    </div>
</div>

<script>
    BX.message({
        SHARE_CART_ALERT_NO_LINK: '<?= CUtil::JSEscape(GetMessage('SHARE_CART_ALERT_NO_LINK')) ?>',
        SHARE_CART_ALERT_COPY_FAIL: '<?= CUtil::JSEscape(GetMessage('SHARE_CART_ALERT_COPY_FAIL')) ?>',
        SHARE_CART_ERROR: '<?= CUtil::JSEscape(GetMessage('SHARE_CART_ERROR')) ?>',
        SHARE_CART_SYSTEM_ERROR: '<?= CUtil::JSEscape(GetMessage('SHARE_CART_SYSTEM_ERROR')) ?>',
        SHARE_CART_COPY_ERROR_CONSOLE: '<?= CUtil::JSEscape(GetMessage('SHARE_CART_COPY_ERROR_CONSOLE')) ?>'        
    });
</script>