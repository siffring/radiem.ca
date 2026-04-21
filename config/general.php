<?php
/**
 * General configuration.
 * @see https://craftcms.com/docs/5.x/reference/config/general.html
 */

use craft\config\GeneralConfig;
use craft\helpers\App;

return GeneralConfig::create()
    ->omitScriptNameInUrls()
    ->defaultWeekStartDay(1)
    ->securityKey(App::env('CRAFT_SECURITY_KEY'))
    ->devMode((bool) App::parseBooleanEnv('$CRAFT_DEV_MODE'))
    ->allowAdminChanges((bool) App::parseBooleanEnv('$CRAFT_ALLOW_ADMIN_CHANGES'))
    ->disallowRobots((bool) App::parseBooleanEnv('$CRAFT_DISALLOW_ROBOTS'));
