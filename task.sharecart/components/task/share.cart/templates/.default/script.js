document.addEventListener('DOMContentLoaded', function () {
    const showPopupBtn = document.getElementById('show-popup-share-cart');
    const popup = document.getElementById('popup-window');
    const overlay = document.getElementById('popup-overlay');
    const closeBtn = document.getElementById('close-popup');
    const linkInput = document.getElementById('share-cart-link');
    const copyBtn = document.getElementById('copy-link-button');

    function openPopup() {
        popup.classList.remove('hidden');
        overlay.classList.remove('hidden');

        BX.ajax.runComponentAction('task:share.cart', 'getShareCartLink', {
            mode: 'class'
        })
        .then(function (response) {
            if (response.data.success) {
                linkInput.value = response.data.link;
            } 
            else {
                alert(BX.message('SHARE_CART_ERROR') + ": " + response.data.error);
            }            
        })
        .catch(function (error) {
            alert(BX.message('SHARE_CART_SYSTEM_ERROR') + ": " + error);            
        });
    }

    function closePopup() {
        popup.classList.add('hidden');
        overlay.classList.add('hidden');
    }

    function copyLink() {
        const link = linkInput.value;
        if (!link) {
            alert(BX.message('SHARE_CART_ALERT_NO_LINK'));
            return;
        }

        navigator.clipboard.writeText(link)            
            .catch(err => {
                console.error(BX.message('SHARE_CART_COPY_ERROR_CONSOLE') + ": " + err);
                alert(BX.message('SHARE_CART_ALERT_COPY_FAIL'));
            });
    }

    showPopupBtn.addEventListener('click', openPopup);
    closeBtn.addEventListener('click', closePopup);
    overlay.addEventListener('click', closePopup);
    copyBtn.addEventListener('click', copyLink);
});