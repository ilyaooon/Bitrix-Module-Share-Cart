<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);


if ($this->startResultCache()) {
    $arParams['BUTTON_TEXT'] ?? Loc::getMessage('SHARE_CART_BUTTON_TEXT_DEFAULT');
    $arParams['POPUP_TITLE'] ?? Loc::getMessage('SHARE_CART_DEFAULT_POPUP_TITLE');
    $arParams['POPUP_DESCRIPTION'] ?? Loc::getMessage('SHARE_CART_DEFAULT_POPUP_DESC');

    $this->includeComponentTemplate();
}
?>