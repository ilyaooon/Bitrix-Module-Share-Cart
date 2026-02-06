<?
use Bitrix\Main\Engine\Contract\Controllerable;
use Bitrix\Main\Engine\ActionFilter;
use Bitrix\Main\Web\Json;
use Bitrix\Sale\Fuser;
use Bitrix\Sale\Basket;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Type\DateTime;
use Bitrix\Main\Context;
use Bitrix\Main\Localization\Loc;
use Task\Sharecart\ModuleChecker;

if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
Loc::loadMessages(__FILE__);

class TaskShareCartComponentController extends CBitrixComponent implements Controllerable
{    
    private const HL_BLOCK_NAME = 'ShareCartLinks';

    public function configureActions()
    {
        return [
            'getShareCartLink' => [
                'prefilters' => [
                    new ActionFilter\HttpMethod([ActionFilter\HttpMethod::METHOD_POST])
                ],
            ],
        ];
    }

    protected function getPropertyValueByCode($cartItem, string $code)
    {       
        $propertyCollection = $cartItem->getPropertyCollection();

        foreach ($propertyCollection as $property) {     
            if ($property->getField('CODE') === $code) {
                return $property->getField('VALUE');
            }
        }
       
        return null; 
    }

    public function getShareCartLinkAction()
    {        
        if (!ModuleChecker::allLoaded(['task.sharecart', 'sale', 'highloadblock', 'main', 'seo'])) {
            return [
                'success' => false,
                'error' => Loc::getMessage('SHARE_CART_MODULES_LOAD_ERROR')
            ];
        }
        
        $siteId = Context::getCurrent()->getSite();
        $cart = Basket::loadItemsForFUser(Fuser::getId(), $siteId);
        $items = [];    
        
        
        foreach ($cart as $cartItem) {      

            $article = $this->getPropertyValueByCode($cartItem, 'ARTNUMBER');
            $color = $this->getPropertyValueByCode($cartItem, 'COLOR_REF');

            $items[] = [
                'PRODUCT_ID' => $cartItem->getProductId(),
                'QUANTITY' => $cartItem->getQuantity(),           
                'NAME' => $cartItem->getField('NAME'),
                'ARTICLE' => $article,
                'COLOR' => $color
            ];            
        }

        if (empty($items)) {
            return [
                'success' => false,
                'error' => Loc::getMessage('SHARE_CART_EMPTY')
            ];
        }

        usort($items, function ($a, $b) {
            return $a['PRODUCT_ID'] <=> $b['PRODUCT_ID'];
        });
        $encodedCart = Json::encode($items);

        $hlblockRes = HighloadBlockTable::getList([
            'filter' => ['=NAME' => self::HL_BLOCK_NAME]
        ]);

        if (!($hlblock = $hlblockRes->fetch())) {
            return [
                'success' => false,
                'error' => Loc::getMessage('SHARE_CART_HL_NOT_FOUND')
            ];
        }

        $entity = HighloadBlockTable::compileEntity($hlblock);
        $entityClass = $entity->getDataClass();

        $entityDataRes = $entityClass::getList(array(
        'select' => ['UF_CODE'],
        'filter' => ['UF_CART_DATA' => $encodedCart],
        'limit' => 1
        ));
        
        $uniqueCode = null;
        $shortUriCode = null;

        if ($entityData = $entityDataRes->fetch()) {
            $uniqueCode = $entityData['UF_CODE'];
            $shortUriCode = "~" . $uniqueCode;

            $checkShort = \CBXShortUri::getList(
                [],
                ['SHORT_URI' => $shortUriCode],
                false,
                false,
                ['ID']
            )->fetch();

            if (!$checkShort) {
                $resultShort = \CBXShortUri::Add([
                    'URI' => '/?action=load_shared_cart&id=' . urlencode($uniqueCode),
                    'SHORT_URI' => $shortUriCode,
                    'STATUS' => '301',
                ]);

                if (!$resultShort) {
                    return [
                        'success' => false,
                        'error' => Loc::getMessage('SHARE_CART_SAVE_ERROR_SHORT')
                    ];
                }
            }

        } 
        else {
            do  {        
                $uniqueCode = bin2hex(random_bytes(4));
                $shortUriCode = "~" . $uniqueCode;

                $checkHl = $entityClass::getList([
                    'filter' => ['UF_CODE' => $uniqueCode],
                    'select' => ['ID'],
                    'limit' => 1
                ])->fetch();

                $checkShort = \CBXShortUri::getList(
                    [],
                    ['SHORT_URI' => $shortUriCode],
                    false,
                    false,
                    ['ID']
                )->fetch();

            } while ($checkHl || $checkShort);

            $resultHL = $entityClass::add([
                'UF_CODE' => $uniqueCode,
                'UF_CART_DATA' => $encodedCart,
                'UF_CREATED_AT' => new DateTime()
            ]);

            if (!$resultHL->isSuccess()) {
                return [
                    'success' => false,
                    'error' => Loc::getMessage('SHARE_CART_SAVE_ERROR_HL')
                ];
            }

            $targetUri = '/?action=load_shared_cart&id=' . urlencode($uniqueCode);

            $resultShort = \CBXShortUri::Add([
                'URI' => $targetUri,
                'SHORT_URI' => $shortUriCode,
                'STATUS' => '301',
            ]);

            if (!$resultShort) {
                return [
                    'success' => false,
                    'error' => Loc::getMessage('SHARE_CART_SAVE_ERROR_SHORT')
                ];
            }
        }

        $shortLink = "https://" . $_SERVER["HTTP_HOST"] . "/" . $shortUriCode;

        return [
            'success' => true,
            'link' => $shortLink
        ];
    }    

    public function executeComponent()
    {
        $this->includeComponentTemplate();
    }
}
?>