# Yii3 CMS

Yii3 CMS is a content management system based on the [Yii3 framework](https://yii3.yiiframework.com) that uses the [Doctrine ORM](https://www.doctrine-project.org/). It can be customised using the [Composer](https://getcomposer.org/) package manager.

## Features

- Create and manage pages, posts, and navigation.
- Design SEO-friendly URLs.
- Manage permissions.

## Requirements

 - PHP 8.2 or higher.

## How to use

 1. Create a new project from a template using the [Composer](https://getcomposer.org/) package manager:
```bash
composer create-project klsoft/yii3-cms my_site
cd my_site
```
2. Configure the Doctrine connection in the `config/common/params.php`.
3. Create and initialise the database schema:
```bash
./yii init
```
4. To run the application:
```bash
./yii serve
```
To run the application using the specified options:
```bash
./yii serve --address=127.0.0.1 --port=8080
```

Open your browser to the URL [http://localhost:8080](http://localhost:8080)

If you would prefer to use a different web server, please refer to the [Configuring web servers](https://yiisoft.github.io/docs/cookbook/configuring-webservers/general.html) section.
To achieve [the best performance](https://dev.to/klsoft/benchmark-testing-of-frankenphp-vs-swoole-in-yii-3-88i), use the [Swoole](https://github.com/swoole/swoole-src) HTTP server via the [klsoft-web/yii3-swoole](https://github.com/klsoft-web/yii3-swoole) package.

## How to use with Docker

 1. Clone the repository.
 2. Uncomment the line `'host' => 'mysql'` in the `config/common/params.php`
 3. Start the application: 
    ```bash 
    docker compose up -d 
    ```
 4. Create and initialise the database schema:
    ```bash 
    docker compose exec app ./yii init 
    ```

Open your browser to the URL [http://localhost:8080](http://localhost:8080)

## Demo data

The [klsoft/yii3-cms-demo-data](https://github.com/klsoft-web/yii3-cms-demo-data) package provides demo data for the Yii3 CMS, making it easier for new users to get started.

## Yii3 CMS Structure

The Yii3 CMS has two default parts: public and administrative. The public part is provided by the [klsoft-web/yii3-cms-site-bootstrap5](https://github.com/klsoft-web/yii3-cms-site-bootstrap5) package. The administrative part is provided by the [klsoft-web/yii3-cms-admin-bootstrap5](https://github.com/klsoft-web/yii3-cms-admin-bootstrap5) package.
You can replace either of these parts using the [Composer](https://getcomposer.org/) package manager. First install the new part with the `composer require new-part` command. Then, remove the old part with the `composer remove old-part` command.  Alternatively, you can combine these two commands into one line using the control operator `&&`: `composer require new-part && composer remove old-part`.

## Developing a package for the Yii3 CMS

The Yii3 CMS's default configuration consists of only two parts, though installing additional packages can increase this number. These packages must be configured with their own routes in the `config/routes.php` file. All parts except the public one require a configuration parameter key and a route prefix.

When creating a package for the Yii3 CMS, you can use the provided parameters or develop your own.

The parameters for the public part:
```php
//config/params.php

use Klsoft\Yii3CmsSiteBootstrap5\Presentation\NotFound\NotFoundHandler;

return [
    'klsoft/yii3-cms' => [
        'routes' => [
                Group::create()
                    ->routes(
                        // ...
                    ),
        ],
        'fallbackHandler' => Reference::to(NotFoundHandler::class),
        'layout' => '@vendor/klsoft/yii3-cms-site-bootstrap5/src/Presentation/Shared/Layout/Main/layout.php',
    ],
];
```

You can override the `['klsoft/yii3-cms']['routes']` parameter in the `config/common/yii3-cms-routes.php` file, as well as the `['klsoft/yii3-cms']['fallbackHandler']` and `['klsoft/yii3-cms']['layout']` parameters in the `config/web/di/application.php` file.

The parameters for the administrative part:
```php
//config/params.php

return [
    'klsoft/yii3-cms' => [
        'admin' => [
            // ...
    ],
];
```

The routes for the administrative part:
```php
//config/routes.php

use Klsoft\Yii3Authz\Middleware\Authorization;
use Yiisoft\Csrf\CsrfTokenMiddleware;
use Yiisoft\ErrorHandler\Middleware\ErrorCatcher;
use Yiisoft\Router\Group;
use Yiisoft\Router\Route;
use Yiisoft\Session\SessionMiddleware;
use Yiisoft\Yii\Auth\Session\Login\Cookie\CookieLoginMiddleware;

return [
    Group::create(prefix: '/admin')
        ->prependMiddleware(
            ErrorCatcher::class,
            SessionMiddleware::class,
            CookieLoginMiddleware::class,
            CsrfTokenMiddleware::class,
            Authentication::class,
            Authorization::class
        )
        ->routes(
            // ...        
        ),
];
```

To develop your own set of entities, create a package and add the following configuration to the `config/di.php` file: 

```php
//config/di.php

use Doctrine\Persistence\Mapping\Driver\ClassLocator;
use Doctrine\Persistence\Mapping\Driver\ClassNames;

return [
    ClassLocator::class => new ClassNames(
        [
            MyEntity::class
        ]
    ),
];
```

Note that all parts of Yii3 CMS have to depend on the same package containing the set of entities. Use the [klsoft/yii3-cms-entities](https://github.com/klsoft-web/yii3-cms-entities) package as a sample.
