<?
namespace Task\Sharecart;

use Bitrix\Main\Context;
use Bitrix\Highloadblock\HighloadBlockTable;
use Bitrix\Main\Web\Json;
use Bitrix\Sale\Fuser;
use Bitrix\Sale\Basket;
use Bitrix\Catalog\PriceTable;

class EventHandlers
{
    private const HL_BLOCK_NAME = 'ShareCartLinks';

    public static function onBeforeProlog()
    {
        $request = Context::getCurrent()->getRequest();

        if ($request->get("action") !== "load_shared_cart" || !$request->get("id")) {
            return;
        }

        $code = preg_replace("/[^a-zA-Z0-9]/", "", $request->get("id"));
        if (!$code) return;

        if (!ModuleChecker::allLoaded(['highloadblock', 'sale', 'catalog'])) {
            return;
        }

        $hlblockRes = HighloadBlockTable::getList([
            'filter' => ['=NAME' => self::HL_BLOCK_NAME]
        ]);

        if (!($hlblock = $hlblockRes->fetch())) {
            return;
        }

        $entity = HighloadBlockTable::compileEntity($hlblock);
        $entityClass = $entity->getDataClass();

        $hlItem = $entityClass::getList([
            'filter' => ['UF_CODE' => $code],
            'limit' => 1
        ])->fetch();

        if (!$hlItem || empty($hlItem['UF_CART_DATA'])) {
            return;
        }

        $cartItems = Json::decode($hlItem['UF_CART_DATA']);
        if (!is_array($cartItems)) {
            return;
        }

        $siteId = Context::getCurrent()->getSite();

        $fuserId = Fuser::getId();
        $cart = Basket::loadItemsForFUser($fuserId, $siteId);

        foreach ($cartItems as $cartItem) {
            $productId = (int)($cartItem['PRODUCT_ID'] ?? 0);
            $quantity = (float)($cartItem['QUANTITY'] ?? 0);
            $name = $cartItem['NAME'] ?? "";

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $alreadyInCart = false;
            foreach ($cart as $item) {
                if ((int)$item->getProductId() === $productId) {
                    $alreadyInCart = true;
                    break;
                }
            }
            if ($alreadyInCart) {
                continue;
            }

            $priceRow = PriceTable::getList([
                'filter' => ['PRODUCT_ID' => $productId],
                'order' => ['CATALOG_GROUP_ID' => 'ASC'],
                'limit' => 1
            ])->fetch();

            if (!$priceRow) {
                continue;
            }

            $newItem = $cart->createItem('catalog', $productId);
            $newItem->setFields([
                'QUANTITY' => $quantity,
                'CURRENCY' => $priceRow['CURRENCY'],
                'PRICE' => $priceRow['PRICE'],
                'CUSTOM_PRICE' => 'Y',
                'NAME' => $name 
            ]);      

            $propertyCollection = $newItem->getPropertyCollection();
            $properties = [];

            if (!empty($cartItem['ARTICLE'])) {
                $properties[] = [
                    'NAME' => 'Артикул',
                    'CODE' => 'ARTNUMBER',
                    'VALUE' => $cartItem['ARTICLE'],
                    'SORT' => 100
                ];
            }

            if (!empty($cartItem['COLOR'])) {
                $properties[] = [
                    'NAME' => 'Цвет',
                    'CODE' => 'COLOR_REF',
                    'VALUE' => $cartItem['COLOR'],
                    'SORT' => 200
                ];
            }

            $propertyCollection->setProperty($properties);
            
        }

        $saveResult = $cart->save();
        
        LocalRedirect('/personal/cart/');
    }
}
?>