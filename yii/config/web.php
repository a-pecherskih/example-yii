<?php

$params = require __DIR__ . '/params.php';
$db = require __DIR__ . '/db.php';
$definitions = require __DIR__ . '/definitions.php';

$config = [
    'id' => 'basic',
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log'],
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],
    'modules' => [
        'gridview' => [
            'class' => \kartik\grid\Module::class,
            'i18n' => [
                'class' => \yii\i18n\PhpMessageSource::class,
                'basePath' => '@kvgrid/messages',
                'forceTranslation' => true
            ],
        ],
    ],
    'language' => 'ru-RU',
    'homeUrl' => '/admin',
    'components' => [
        'request' => [
            'cookieValidationKey' => 'tba_dgR6PXrOMY21wvgXQqORCpiIorMk',
            'enableCookieValidation' => true,
            'enableCsrfValidation' => true,
            'parsers' => [
                'application/json' => 'yii\web\JsonParser',
            ]
        ],
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        'user' => [
            'identityClass' => \app\apps\Infrastructure\Auth\IdentityUser::class,
            'enableAutoLogin' => true,
            'loginUrl' => '/admin/login'
        ],
        'session' => [
            'timeout' => 3600 * 24 * 7,
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'mailer' => [
            'class' => \yii\symfonymailer\Mailer::class,
            'viewPath' => '@app/mail',
            // send all mails to a file by default.
            'useFileTransport' => true,
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error', 'warning'],
                    'logVars' => [],
                    'maxLogFiles' => 7,
                    'logFile' => '@runtime/logs/app-' . date('Y-m-d') . '.log'
                ],
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['info', 'warning', 'error'],
                    'categories' => ['request_log'],
                    'logFile' => '@runtime/logs/requests/request-' . date('Y-m-d') . '.log',
                    'logVars' => [],
                    'maxFileSize' => 1024 * 2,
                    'maxLogFiles' => 5,
                ],
            ],
        ],
        'db' => $db,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'enableStrictParsing' => true,
            'showScriptName' => false,
            'suffix' => '/',
            'normalizer' => [
                'class' => 'yii\web\UrlNormalizer',
                'action' => null,
                'normalizeTrailingSlash' => true,
            ],
            'rules' => [
                new \yii\web\GroupUrlRule([
                    'prefix' => 'admin',
                    'routePrefix' => 'admin',
                    'rules' => [
                        '' => 'admin/index',
                        'login' => 'auth/login',
                        'logout' => 'auth/logout',
                        'sluggable' => 'slug/sluggable',
                        'blog' => 'blog/blog/index',
                        'blog/create' => 'blog/blog/create',
                        'blog/update/<id:\d+>' => 'blog/blog/update',
                        'blog/delete/<id:\d+>' => 'blog/blog/delete',
                        'blog-category' => 'blog/blog-category/index',
                        'blog-category/create' => 'blog/blog-category/create',
                        'blog-category/update/<id:\d+>' => 'blog/blog-category/update',
                        'blog-category/delete/<id:\d+>' => 'blog/blog-category/delete',
                        'blog-tag' => 'blog/blog-tag/index',
                        'blog-tag/create' => 'blog/blog-tag/create',
                        'blog-tag/update/<id:\d+>' => 'blog/blog-tag/update',
                        'blog-tag/delete/<id:\d+>' => 'blog/blog-tag/delete',
                        'menu' => 'menu/menu/index',
                        'menu/create' => 'menu/menu/create',
                        'menu/<id:\d+>' => 'menu/menu/update',
                    ],
                ]),
                '' => 'site/index',
                'api/menu' => 'menu/index',
                'api/blog' => 'blog-list/index',
            ],
        ],
    ],
    'container' => [
        'definitions' => $definitions
    ],
    'params' => $params,
];

if (YII_ENV_DEV) {
    // configuration adjustments for 'dev' environment
    $config['bootstrap'][] = 'debug';
    $config['modules']['debug'] = [
        'class' => 'yii\debug\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
//        'allowedIPs' => ['*'],
    ];

    $config['bootstrap'][] = 'gii';
    $config['modules']['gii'] = [
        'class' => 'yii\gii\Module',
        // uncomment the following to add your IP if you are not connecting from localhost.
        //'allowedIPs' => ['127.0.0.1', '::1'],

        //Сделать доступной страницу gii
//        'allowedIPs' => ['*'],
    ];
}

\yii\base\Event::on(\yii\web\Controller::class, \yii\web\Controller::EVENT_AFTER_ACTION, function ($event) {
    $requestData = [
        'method' => Yii::$app->request->getMethod(),
        'url' => Yii::$app->request->getAbsoluteUrl(),
        'body' => Yii::$app->request->getBodyParams(),
        'ip' => Yii::$app->request->userIP
    ];

    Yii::info("Получен запрос: " . json_encode($requestData, JSON_UNESCAPED_SLASHES), 'request_log');
});

return $config;
