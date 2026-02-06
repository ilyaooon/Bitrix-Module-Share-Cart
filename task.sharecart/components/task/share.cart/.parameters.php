<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentParameters = [
    "GROUPS" => [],
    "PARAMETERS" => [
        "CACHE_TYPE" => [
            "PARENT" => "BASE",
            "NAME" => Loc::getMessage("SHARE_CART_PARAM_CACHE_TYPE"),
            "TYPE" => "LIST",
            "VALUES" => [
                "A" => Loc::getMessage("SHARE_CART_CACHE_TYPE_AUTO"),
                "Y" => Loc::getMessage("SHARE_CART_CACHE_TYPE_YES"),
                "N" => Loc::getMessage("SHARE_CART_CACHE_TYPE_NO"),
            ],
            "DEFAULT" => "A",
        ],
        "CACHE_TIME" => [
            "DEFAULT" => 3600,
        ],
        "BUTTON_TEXT" => [
            "PARENT" => "BASE",
            "NAME" => Loc::getMessage("SHARE_CART_PARAM_BUTTON_TEXT"),
            "TYPE" => "STRING",
            "DEFAULT" => Loc::getMessage("SHARE_CART_BUTTON_TEXT_DEFAULT"),
        ],
        "POPUP_TITLE" => [
            "PARENT" => "BASE",
            "NAME" => Loc::getMessage("SHARE_CART_PARAM_POPUP_TITLE"),
            "TYPE" => "STRING",
            "DEFAULT" => Loc::getMessage("SHARE_CART_DEFAULT_POPUP_TITLE"),
        ],
        "POPUP_DESCRIPTION" => [
            "PARENT" => "BASE",
            "NAME" => Loc::getMessage("SHARE_CART_PARAM_POPUP_DESC"),
            "TYPE" => "TEXTAREA",
            "DEFAULT" => Loc::getMessage("SHARE_CART_DEFAULT_POPUP_DESC"),
            'COLS' => 40,            
            'ROWS' => 10,
        ],
    ]
];
?>