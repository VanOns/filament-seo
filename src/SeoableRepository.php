<?php

namespace VanOns\FilamentSeo;

use Illuminate\Routing\Route;
use ReflectionException;
use ReflectionMethod;
use Throwable;
use VanOns\FilamentSeo\Contracts\Seoable;

class SeoableRepository
{
    public function getSeoable(): Seoable
    {
        try {
            $route = request()->route();
            if ($route instanceof Route && $seoable = $this->getSeoableFromAttribute($route)) {
                return $seoable;
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $this->getFallback();
    }

    public function getFallback(): Seoable
    {
        return app(config('seo.fallback'));
    }

    /**
     * @throws ReflectionException
     */
    protected function getSeoableFromAttribute(Route $route): ?Seoable
    {
        $controller = $route->getControllerClass();

        if (!$controller || !class_exists($controller)) {
            return null;
        }

        $method = explode('@', $route->getActionName())[1] ?? '__invoke';
        $reflection = new ReflectionMethod($controller, $method);

        $attribute = collect($reflection->getAttributes(Attributes\Seoable::class))->first()?->newInstance();

        if (!$attribute) {
            return null;
        }

        $parameters = $route->parameters();

        // If not parameter is set, we check if a model instance has been injected
        if (!$attribute->parameter) {
            /** @var Seoable|null $return */
            $return = collect($parameters)->first(fn ($parameter, $key) => is_a($parameter, $attribute->model));

            return $return;
        }

        // If a parameter is set, we try to query the model
        if (isset($parameters[$attribute->parameter])) {
            return $attribute->model::where($attribute->column ?? $attribute->parameter, $parameters[$attribute->parameter])->first();
        }

        return null;
    }
}
