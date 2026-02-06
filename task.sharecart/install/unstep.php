<?
use Bitrix\Main\Localization\Loc;
Loc::loadMessages(__FILE__);

if (!check_bitrix_sessid()) {
    return;
}
$module_id = 'task.sharecart';
?>

<form action="<?= $APPLICATION->GetCurPage() ?>" method="post">
    <?= bitrix_sessid_post() ?>
    <input type="hidden" name="lang" value="<?= LANG ?>">
    <input type="hidden" name="id" value="<?= $module_id ?>">
    <input type="hidden" name="uninstall" value="Y">
    <input type="hidden" name="step" value="2">

    <p><input type="checkbox" name="savedata" id="savedata" value="Y" checked>
    <label for="savedata"><?= Loc::getMessage('TASK_SHARE_DELETE_MODULE_SAVE_HL_DATA')?></label></p>

    <input type="submit" name="inst" value=<?= Loc::getMessage('TASK_SHARE_DELETE_MODULE_SUBMIT_TEXT')?> class="adm-btn-save">
</form>