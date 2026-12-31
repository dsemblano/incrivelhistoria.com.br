<?php

namespace App\View\Composers;

use Log1x\Navi\Navi;
use Roots\Acorn\View\Composer;

class App extends Composer
{
    /**
     * List of views served by this composer.
     *
     * @var array
     */
    protected static $views = [
        '*',
    ];

    /**
     * Cached navigation items for the current request.
     */
    protected static ?array $primaryNavigation = null;

    /**
     * Data to be passed to view before rendering.
     */
    public function with(): array
    {
        return [
            'siteName' => $this->siteName(),
            'primary_navigation' => $this->primaryNavigation(),
        ];
    }

    /**
     * Retrieve the primary navigation (built only once per request).
     */
    public function primaryNavigation(): array
    {
        if (static::$primaryNavigation !== null) {
            return static::$primaryNavigation;
        }

        static::$primaryNavigation = Navi::make()
            ->withDefaultClasses()
            ->build('primary_navigation')
            ->all();

        return static::$primaryNavigation;
    }

    /**
     * Retrieve the site name.
     */
    public function siteName(): string
    {
        return get_bloginfo('name', 'display');
    }
}
