<?php

namespace Reptily\LaravelAttributes\Middlewares;

use Closure;
use Illuminate\Http\Request;
use ReflectionMethod;
use Reptily\LaravelAttributes\ActionInterface;
use Reptily\LaravelAttributes\AttributesInterface;

class AttributeInterceptorMiddleware
{
    /**
     * @throws \ReflectionException
     */
    public function handle(Request $request, Closure $next)
    {
        $route = $request->route();
        if ($route === null || !$route->getActionName() || $route->getActionName() === 'Closure') {
            return $next($request);
        }

        [$controller, $method] = explode('@', $route->getActionName());
        $reflection = new ReflectionMethod($controller, $method);

        $attributes = $reflection->getAttributes();
        $instances = [];

        foreach ($attributes as $attribute) {
            $attrInstance = $attribute->newInstance();
            if (!$attrInstance instanceof AttributesInterface) {
                continue;
            }

            $actionClass = $attrInstance->actionClass();

            if (class_exists($actionClass)) {
                $action = app($actionClass);
                if (!$action instanceof ActionInterface) {
                    return $next($request);
                }

                $action->before($attribute->getArguments());
                $instances[] = ['action' => $action, 'params' => $attribute->getArguments()];
            }
        }

        $response = $next($request);

        foreach ($instances as $item) {
            $item['action']->after($item['params']);
        }

        return $response;
    }
}
