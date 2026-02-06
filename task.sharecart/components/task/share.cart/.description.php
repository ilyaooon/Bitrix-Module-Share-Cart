<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = array(
	"NAME" => Loc::getMessage('SHARE_CART_COMPONENT_DESCRIPTION_NAME'),
	"DESCRIPTION" => Loc::getMessage('SHARE_CART_COMPONENT_DESCRIPTION_DETAIL'),
	"PATH" => array(
		"ID" => "task",
		"NAME" => Loc::getMessage('SHARE_CART_COMPONENT_SECTION_NAME')
	)
);
?>


