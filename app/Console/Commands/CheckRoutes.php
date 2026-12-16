<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use ReflectionFunction;
use ReflectionMethod;

class CheckRoutes extends Command
{
    protected $signature = 'routes:check';
    protected $description = 'Check all registered routes for missing controllers or methods with file trace';

    public function handle()
    {
        $routes = Route::getRoutes();
        $results = [];

        foreach ($routes as $route) {
            $action = $route->getAction();

            if (isset($action['controller'])) {
                $controllerAction = $action['controller'];

                if (strpos($controllerAction, '@') !== false) {
                    // Normal Controller@method route
                    [$controller, $method] = explode('@', $controllerAction);

                    if (!class_exists($controller)) {
                        $results[] = "❌ Missing Controller: {$controller} in route [{$route->uri()}]";
                        continue;
                    }

                    if (!method_exists($controller, $method)) {
                        $results[] = "❌ Missing Method: {$controller}@{$method} in route [{$route->uri()}]";
                        continue;
                    }

                    // Reflection to get file & line
                    $ref = new ReflectionMethod($controller, $method);
                    // $results[] = "✅ {$controller}@{$method} (defined in {$ref->getFileName()}:{$ref->getStartLine()})";
                } else {
                    // Invokable controller
                    if (!class_exists($controllerAction)) {
                        $results[] = "❌ Missing Invokable Controller: {$controllerAction} in route [{$route->uri()}]";
                        continue;
                    }

                    // Reflection on __invoke
                    $ref = new ReflectionMethod($controllerAction, '__invoke');
                    // $results[] = "✅ Invokable {$controllerAction} (defined in {$ref->getFileName()}:{$ref->getStartLine()})";
                }
            } elseif (isset($action['uses']) && $action['uses'] instanceof \Closure) {
                // Closure route
                $ref = new ReflectionFunction($action['uses']);
                // $results[] = "✅ Closure route for [{$route->uri()}] (defined in {$ref->getFileName()}:{$ref->getStartLine()})";
            }
        }

        if (empty($results)) {
            $this->info("🎉 No route errors found!");
        } else {
            foreach ($results as $res) {
                $this->line($res);
            }
        }

        return 0;
    }
}
