<?php

namespace Nexora\Core;

class View
{
    protected static ?string $layout = null;
    protected static array $sections = [];
    protected static ?string $currentSection = null;

    public static function render(string $view, array $data = [])
    {
        extract($data);
        $viewPath = __DIR__ . '/../../app/Views/' . str_replace('.', '/', $view) . '.php';

        if (!file_exists($viewPath)) {
            throw new \Exception("View not found: {$viewPath}");
        }

        ob_start();
        include $viewPath;
        $content = ob_get_clean();

        if (self::$layout) {
            $layoutPath = __DIR__ . '/../../app/Views/' . str_replace('.', '/', self::$layout) . '.php';
            if (!file_exists($layoutPath)) {
                throw new \Exception("Layout not found: {$layoutPath}");
            }
            include $layoutPath;
        } else {
            echo $content;
        }
    }

    public static function extends(string $layout)
    {
        self::$layout = $layout;
    }

    public static function startSection(string $name)
    {
        self::$currentSection = $name;
        ob_start();
    }

    public static function endSection()
    {
        self::$sections[self::$currentSection] = ob_get_clean();
        self::$currentSection = null;
    }

    public static function yield(string $name)
    {
        echo self::$sections[$name] ?? '';
    }

    public static function include(string $view)
    {
        $path = __DIR__ . '/../../app/Views/' . str_replace('.', '/', $view) . '.php';
        if (file_exists($path)) {
            include $path;
        }
    }

    public static function component(string $name, array $props = [])
    {
        $path = __DIR__ . '/../../app/Views/components/' . str_replace('.', '/', $name) . '.php';

        if (!file_exists($path)) {
            throw new \Exception("Component {$name} not found at {$path}");
        }

        extract($props);
        include $path;
    }

    public static function renderString(string $content, array $props = [])
    {
        $content = preg_replace_callback(
            '/<x-([\w\-\.]+)(.*?)\/>/s',
            function ($matches) use ($props) {
                $component = str_replace('-', '/', $matches[1]);
                $attrString = $matches[2];

                // Parse attributes
                preg_match_all('/(\w+)="([^"]*)"/', $attrString, $attrMatches, PREG_SET_ORDER);
                $componentProps = $props;
                foreach ($attrMatches as $attr) {
                    $componentProps[$attr[1]] = $attr[2];
                }

                ob_start();
                self::component($component, $componentProps);
                return ob_get_clean();
            },
            $content
        );

        return $content;
    }
}
