<?php

declare(strict_types=1);

use Klsoft\Yii3CmsEntities\Data\Application\ApplicationParams;
use Yiisoft\Aliases\Aliases;
use Yiisoft\Assets\AssetManager;
use Yiisoft\Definitions\Reference;
use Yiisoft\Router\CurrentRoute;
use Yiisoft\Router\UrlGeneratorInterface;
use Yiisoft\Translator\TranslatorInterface;
use Yiisoft\Yii\View\Renderer\CsrfViewInjection;
use Yiisoft\Yii\Auth\Session\Login\Cookie\ForceAddCookiePolicy;

return [
    'yiisoft/view' => [
        'basePath' => null,
        'parameters' => [
            'assetManager' => Reference::to(AssetManager::class),
            'applicationParams' => Reference::to(ApplicationParams::class),
            'aliases' => Reference::to(Aliases::class),
            'urlGenerator' => Reference::to(UrlGeneratorInterface::class),
            'currentRoute' => Reference::to(CurrentRoute::class),
            'translator' => Reference::to(TranslatorInterface::class),
        ],
    ],

    'yiisoft/yii-view-renderer' => [
        'injections' => [
            Reference::to(CsrfViewInjection::class),
        ],
    ],
    
    'yiisoft/yii-auth-session' => [
        'cookieLogin' => [
            'forceAddCookiePolicy' => ForceAddCookiePolicy::AfterLogin,
            'encryptorKey' => '', // secret key to encrypt the auto-login cookie value, set it to `null` to store it unencrypted
            'signerKey' => null, // secret key to sign the auto-login cookie value, set it to `null` to store it unsigned
        ],
    ],
];
