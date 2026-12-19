<?php

namespace Megaads\Apify\Middlewares;

use Illuminate\Support\Facades\Schema;

class CheckEntityExistMiddleware
{

    public function handle($request, \Closure $next)
    {
        $entity = $this->getEntity($request->route());
        if (
            !empty($entity)
            && (
                strpos($entity, '.') !== false
                || (!$this->hasModel($entity) && !Schema::hasTable($entity))
            )
        ) {
            return response()->json([
                'error' => '404 not found',
            ], 404);
        }

        return $next($request);
    }

    /**
     * Lumen: $request->route() is an array [found, action, params].
     * Laravel: it is an Illuminate\Routing\Route object (array access fatals).
     */
    protected function getEntity($routeInfo)
    {
        if (is_array($routeInfo)) {
            return isset($routeInfo[2]['entity']) ? $routeInfo[2]['entity'] : null;
        }
        if (is_object($routeInfo) && method_exists($routeInfo, 'parameter')) {
            return $routeInfo->parameter('entity');
        }
        return null;
    }

    protected function hasModel($entity)
    {
        $modelNameSpace = env('APIFY_MODEL_NAMESPACE', 'App\Models');
        $entityClass = $modelNameSpace . '\\' . $entity;
        if (class_exists($entityClass)) {
            return true;
        } else {
            $entityClass = $modelNameSpace . '\\' . str_replace('_', '', ucwords($entity, '_'));
            if (class_exists($entityClass)) {
                return true;
            }
        }

        return false;
    }

}
