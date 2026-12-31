<?php

declare(strict_types=1);

/**
 * Routes of the bytic modules. The Symfony controllers in src/Controller/ have their routes as attributes.
 *
 * A route named module.controller.action is also the URL of the matching record method: $post->getURL()
 * is "frontend.posts.view" in the blog. Without such a route the record uses "module.default".
 */

use Nip\Router\Route\LiteralRoute;
use Nip\Router\Route\Route;
use Nip\Router\RouteCollection;
use Nip\Router\RouteFactory;

$routes = new RouteCollection();

$frontend = static fn (string $class, string $path, string $controller, string $action) => new $class(
    $path,
    ['module' => 'frontend', 'controller' => $controller, 'action' => $action]
);

$routes->add('frontend', $frontend(LiteralRoute::class, '/', 'index', 'index'));
$routes->add('frontend.posts.index', $frontend(LiteralRoute::class, '/blog', 'posts', 'index'));
$routes->add('frontend.posts.comment', $frontend(Route::class, '/blog/posts/{slug}/comment', 'posts', 'comment'));
$routes->add('frontend.posts.view', $frontend(Route::class, '/blog/posts/{slug}', 'posts', 'view'));
$routes->add('frontend.security.login', $frontend(LiteralRoute::class, '/login', 'security', 'login'));
$routes->add('frontend.security.logout', $frontend(LiteralRoute::class, '/logout', 'security', 'logout'));
$routes->add('frontend.users.profile', $frontend(LiteralRoute::class, '/profile', 'users', 'profile'));

// "admin" for /admin and "admin.default" for /admin/{controller}/{action}
RouteFactory::generateIndexRoute($routes, 'admin', null, '/admin', ['module' => 'admin']);
RouteFactory::generateStandardRoute($routes, 'admin.default', null, '/admin', null, ['module' => 'admin']);

return $routes;
