<?php

namespace uuric\analyze;

use portalium\base\Event;
use uuric\analyze\components\TriggerActions;

class Module extends \portalium\base\Module
{
    public static $tablePrefix = 'analyze_';
    
    public static $name = 'analyze';

    public static $description = 'analyze Module';

    public $apiRules = [
        [
            'class' => 'yii\rest\UrlRule',
            'controller' => [
                'analyze/default',
            ]
        ],
    ];
    
    public static function moduleInit()
    {
        self::registerTranslation('analyze','@uuric/analyze/messages',[
            'analyze' => 'analyze.php',
        ]);
    }

    public static function t($message, array $params = [])
    {
        return parent::coreT('analyze', $message, $params);
    }

    /* 
        public function registerEvents()
        {
            Event::on($this::className(), UserModule::EVENT_USER_DELETE_BEFORE, [new TriggerActions(), 'onUserDeleteBefore']);
        } 
    */
}