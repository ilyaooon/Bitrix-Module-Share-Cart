<?
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\EventManager;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\Application;
use Task\Sharecart\ModuleChecker;

Loc::loadMessages(__FILE__);

class task_sharecart extends CModule
{
    public function __construct()
    {
        require_once __DIR__ . '/../include.php';
        require_once __DIR__ . '/../lib/ModuleChecker.php';
        include __DIR__ . '/version.php';

        $this->MODULE_ID = 'task.sharecart';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
        $this->MODULE_NAME = Loc::getMessage('TASK_SHARE_CART_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('TASK_SHARE_CART_MODULE_DESCRIPTION');
        $this->MODULE_GROUP_RIGHTS = 'N';
        $this->PARTNER_NAME = Loc::getMessage('TASK_SHARE_CART_PARTNER_NAME');
        $this->PARTNER_URI = 'https://example.com';
    }    

    private const HL_BLOCK_NAME = 'ShareCartLinks';

    protected $hlBlockId = null;

    public function DoInstall()
    {
        if (!ModuleChecker::allLoaded(['sale', 'highloadblock', 'main', 'seo', 'catalog'])){
            throw new \Exception(Loc::getMessage('TASK_SHARE_CART_MODULES_LOAD_ERROR'));
        }

        CopyDirFiles(__DIR__.'/../components', $_SERVER['DOCUMENT_ROOT'].'/local/components', true, true);

        ModuleManager::registerModule($this->MODULE_ID);

        $existingHL = $this->getHLBlock();
        if ($existingHL) {
            $this->hlBlockId = $existingHL['ID'];
        }
        else {
            $hlBlockId = $this->createHLBlock();
            if ($hlBlockId) {
                $this->hlBlockId = $hlBlockId;
                $this->createUserFields($hlBlockId);
            } 
            else {
                throw new \Exception( Loc::getMessage('TASK_SHARE_CART_INSTALL_ERROR_HLBLOCK') . self::HL_BLOCK_NAME);
            }
        }

        EventManager::getInstance()->registerEventHandlerCompatible(
            "main",
            "OnBeforeProlog",
            $this->MODULE_ID,
            "Task\\Sharecart\\EventHandlers",
            "onBeforeProlog"
        );
    }

    public function DoUninstall()
    {
        global $APPLICATION, $step;

        $step = (int)$step;

        if ($step < 2) {
            $APPLICATION->IncludeAdminFile(
                Loc::getMessage('TASK_SHARE_CART_UNINSTALL_TITLE') . $this->MODULE_ID,
                __DIR__ . '/unstep.php'
            );
        } 
        else {            
            EventManager::getInstance()->unRegisterEventHandler(
                "main",
                "OnBeforeProlog",
                $this->MODULE_ID,
                "Task\\Sharecart\\EventHandlers",
                "onBeforeProlog"
            );

            $saveData = $_REQUEST['savedata'] === 'Y';

            if (!$saveData) {
                $hlBlock = $this->getHLBlock();
                if ($hlBlock) {
                    $this->hlBlockId = $hlBlock['ID'];
                    $this->deleteUserFields();
                    $this->deleteHLBlock();
                    $this->deleteShortLinks();
                }
            }

            DeleteDirFilesEx('/local/components/task/share.cart');

            ModuleManager::unRegisterModule($this->MODULE_ID);
        }
    }

    protected function deleteShortLinks()
    {
        if (!ModuleChecker::allLoaded(['main'])) return;

        $connection = Application::getConnection();

        $sql = "DELETE FROM b_short_uri WHERE URI LIKE '%action=load_shared_cart%'";

        $connection->queryExecute($sql);
    }   

    protected function getHLBlock()
    {       
        if (!ModuleChecker::allLoaded(['highloadblock'])) {
            return null;
        }

        return HighloadBlockTable::getList([
            'filter' => ['=NAME' => self::HL_BLOCK_NAME]
        ])->fetch();
    }    

    protected function createHLBlock()
    {
        if (!ModuleChecker::allLoaded(['highloadblock'])) {
            return false;
        }

        $hlBlock = $this->getHLBlock();
        if ($hlBlock) {
            return (int)$hlBlock['ID']; 
        }

        $result = HighloadBlockTable::add([
            'NAME' => self::HL_BLOCK_NAME,
            'TABLE_NAME' => 'task_sharecart_links',
        ]);

        if ($result->isSuccess()) {
            return (int)$result->getId();
        }

        return false;
    }

    protected function createUserFields($hlBlockId)
    {
        if (!$hlBlockId) return;
        if (!ModuleChecker::allLoaded(['main'])) return;
        
        $entityId = 'HLBLOCK_' . $hlBlockId;

        $fields = [
            [
                'FIELD_NAME' => 'UF_CODE',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_CODE',
                'SORT' => 100,
                'MULTIPLE' => 'N',
                'MANDATORY' => 'Y',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => 20,
                    'MAX_LENGTH' => 20,
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => [
                    'ru' => Loc::getMessage('TASK_SHARE_CART_FIELD_UF_CODE_LABEL'),
                ],
            ],
            [
                'FIELD_NAME' => 'UF_CART_DATA',
                'USER_TYPE_ID' => 'string',
                'XML_ID' => 'UF_CART_DATA',
                'SORT' => 200,
                'MULTIPLE' => 'N',
                'MANDATORY' => 'Y',
                'SHOW_FILTER' => 'N',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [
                    'SIZE' => 255,
                    'MAX_LENGTH' => 10000,
                    'DEFAULT_VALUE' => ''
                ],
                'EDIT_FORM_LABEL' => [
                    'ru' => Loc::getMessage('TASK_SHARE_CART_FIELD_UF_CART_DATA_LABEL'),
                ],
            ],
            [
                'FIELD_NAME' => 'UF_CREATED_AT',
                'USER_TYPE_ID' => 'datetime',
                'XML_ID' => 'UF_CREATED_AT',
                'SORT' => 300,
                'MULTIPLE' => 'N',
                'MANDATORY' => 'Y',
                'SHOW_FILTER' => 'Y',
                'SHOW_IN_LIST' => 'Y',
                'EDIT_IN_LIST' => 'Y',
                'IS_SEARCHABLE' => 'N',
                'SETTINGS' => [],
                'EDIT_FORM_LABEL' => [
                    'ru' => Loc::getMessage('TASK_SHARE_CART_FIELD_UF_CREATED_AT_LABEL'),
                ],
            ],
        ];

        $userField = new \CUserTypeEntity();

        foreach ($fields as $field) {
            $exists = false;

            $rsFields = $userField::GetList([], [
                'ENTITY_ID' => $entityId,
                'FIELD_NAME' => $field['FIELD_NAME'],
            ]);

            if ($rsFields->Fetch()) {
                $exists = true;
            }

            if (!$exists) {
                $fieldToAdd = $field;
                $fieldToAdd['ENTITY_ID'] = $entityId;

                $id = $userField->Add($fieldToAdd);

                if (!$id) {
                    global $APPLICATION;
                    $error = $APPLICATION->GetException();
                    $errMsg = $error ? $error->GetString() : Loc::getMessage('TASK_SHARE_CART_UNKNOWN_ERROR');
                    throw new \Exception(Loc::getMessage('TASK_SHARE_CART_USERFIELD_ERROR') . $field['FIELD_NAME'] . ': ' . $errMsg);
                }
            }
        }
    }

    protected function deleteUserFields()
    {
        if (!$this->hlBlockId) {
            $hlBlock = $this->getHLBlock();
            if (!$hlBlock) return;
            $this->hlBlockId = $hlBlock['ID'];
        }

        if (!ModuleChecker::allLoaded(['highloadblock'])) return;

        $entityId = 'HLBLOCK_' . $this->hlBlockId;
        $fieldsToDelete = ['UF_CODE', 'UF_CART_DATA', 'UF_CREATED_AT'];

        $userField = new \CUserTypeEntity();

        foreach ($fieldsToDelete as $fieldName) {
            $rsFields = $userField::GetList([], [
                'ENTITY_ID' => $entityId,
                'FIELD_NAME' => $fieldName,
            ]);
            while ($field = $rsFields->Fetch()) {
                $userField->Delete($field['ID']);
            }
        }
    }

    protected function deleteHLBlock()
    {
        if (!ModuleChecker::allLoaded(['highloadblock'])) return;
        if (!$this->hlBlockId) {
            $hlBlock = $this->getHLBlock();
            if (!$hlBlock) return;
            $this->hlBlockId = $hlBlock['ID'];
        }

        $result = HighloadBlockTable::delete($this->hlBlockId);
        return $result->isSuccess();
    }
}
?>