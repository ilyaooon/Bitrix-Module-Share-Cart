<?
namespace Task\Sharecart;
use Bitrix\Main\Loader;

class ModuleChecker
{      
    public static function allLoaded(array $requiredModules): bool
    {
        foreach ($requiredModules as $module) {
            if (!Loader::includeModule($module)) {
                return false;
            }
        }
        return true;
    }
}
?>