<?php

namespace Reptily\LaravelAttributes;


use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Illuminate\Foundation\Application;
use Reptily\LaravelAttributes\Middlewares\AttributeInterceptorMiddleware;

class LaravelAttributesServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot(Router $router)
    {
        $router->pushMiddlewareToGroup('web', AttributeInterceptorMiddleware::class);
        $router->pushMiddlewareToGroup('api', AttributeInterceptorMiddleware::class);

        /*$this->app->resolving(function (mixed $object, Application $app) {

           dump($object::class);

        });*/

        if ($this->app->runningInConsole()) {
            $this->commands([
                Console\AttributeMakeCommand::class,
                Console\ActionMakeCommand::class,
            ]);
        }
    }
}