<?
use Bitrix\Main\Loader;
use Bitrix\Main\EventManager;

Loader::registerAutoLoadClasses(
    'task.sharecart',
    ['Task\\Sharecart\\EventHandlers' => 'lib/EventHandlers.php'],
);

EventManager::getInstance()->addEventHandler(
    "main",
    "OnBeforeProlog",
    ["Task\\Sharecart\\EventHandlers", "onBeforeProlog"]
);
?>