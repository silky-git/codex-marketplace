<?php

namespace App\View\Presenters;

use Akaunting\Menu\Presenters\Presenter;
use Illuminate\Support\Str;

class Menu extends Presenter
{
    /**
     * {@inheritdoc }.
     */
    public function getOpenTagWrapper()
    {
        return PHP_EOL . '<div class="navbar-inner">
            <!-- Collapse -->
            <div  id="sidenav-collapse-main">
                <!-- Nav items -->
                <ul class="flex flex-col justify-center menu-items-container">' . PHP_EOL;
    }

    /**
     * {@inheritdoc }.
     */
    public function getCloseTagWrapper()
    {
        return PHP_EOL . '</ul>
            </div>
        </div>' . PHP_EOL;
    }

    /**
     * {@inheritdoc }.
     */
    public function getMenuWithoutDropdownWrapper($item)
    {
        $isActive = $item->isActive();
        $isRtl = app()->isLocale('ar');

        return '<li class="menu-item group relative pb-3.5 pt-3 mt-2 rounded-2xl ' . ($isActive ? 'active-item' : '') . '">
            <a id="' . $this->getId($item) . '" class="menu-link group flex items-center" href="' . $item->getUrl() . '" ' . $item->getAttributes() . ' style="padding-inline-start: 24px; padding-inline-end: 24px">
                ' . ($isRtl ? '' : $this->getIcon($item)) . '
                <span class="menu-text" style="margin-inline: 16px">' . $item->title . '</span>
                ' . ($isRtl ? $this->getIcon($item) : '') . '
                <span class="active-indicator"></span>
            </a>
        </li>';
    }

    /**
     * {@inheritdoc }.
     */
    public function getActiveState($item, $state = ' font-semibold')
    {
        return $item->isActive() || $item->hasActiveOnChild() ? $state : '';
    }

    /**
     * Get active state on child items.
     *
     * @param $item
     * @param string $state
     *
     * @return null|string
     */
    public function getActiveStateOnChild($item, $state = 'open')
    {
        return $item->hasActiveOnChild() ? $state : '';
    }

    /**
     * Get active state on child items.
     *
     * @param $item
     * @param string $state
     *
     * @return null|string
     */
    public function getShowStateOnChild($item, $state = 'open')
    {
        return $item->hasActiveOnChild() ? $state : ' ';
    }

    /**
     * {@inheritdoc }.
     */
    public function getDividerWrapper()
    {
        return '<hr class="my-3">';
    }

    /**
     * {@inheritdoc }.
     */
    public function getHeaderWrapper($item)
    {
        return '<h6 class="navbar-heading p-0 text-muted">' . $item->title . '</h6>';
    }

    /**
     * {@inheritdoc }.
     */
    public function getMenuWithDropDownWrapper($item)
    {
        $id = Str::slug($item->title);
        $isActive = $item->hasActiveOnChild();
        $isRtl = app()->isLocale('ar');

        return '
        <details ' . $this->getActiveStateOnChild($item) . ' class="group">
            <summary class="menu-item group relative pb-3.5 pt-3 mt-2 rounded-2xl
                ' . ($isActive ? 'active-item' : '') . '
                group-open:bg-indeal-primary
                group-open:text-white">
                <div class="menu-link flex items-center cursor-pointer w-full" style="padding-inline-start: 24px; padding-inline-end: 24px">
                    ' . $this->getIcon($item) . '
                    <span class="menu-text" style="margin-inline: 16px">' . $item->title . '</span>
                    ' . $this->getChevron($item) . '
                    <span class="active-indicator"></span>
                </div>
            </summary>

            <div class="ml-8 tree-style-submenu dropdown-submenu" id="navbar-' . $id . '">
            <ul class="relative pb-1">
                ' . $this->getChildMenuItems($item) . '
            </ul>
        </div>
        </details>'
        . PHP_EOL;
    }


    /**
     * Get multilevel menu wrapper.
     *
     * @param \Akaunting\Menu\MenuItem $item
     *
     * @return string`
     */
    public function getMultiLevelDropdownWrapper($item)
    {
        $id = Str::slug($item->title);

        return '<details class="relative">
                    <summary class="' . $this->getClass($item). '" href="#navbar-' . $id . '" aria-controls="navbar-' . $id . '">
                        <div class="pb-3.5 pt-3.5 flex items-center cursor-pointer text-purple">
                            ' . $this->getIcon($item) . '
                            <span class="text-sm ltr:ml-2 rtl:mr-2'. $this->getActiveState($item) .'">' . $item->title . '</span>
                            <span class="bg-purple absolute h-5 -right-5 rounded-tl-lg rounded-bl-lg opacity-0 group-hover:opacity-100 transition-all" style="width: 5px;"></span>
                            ' . $this->getChevron($item) . '
                        </div>
                    </summary>
                    <div class="ml-8 tree-style-submenu dropdown-submenu' . $this->getShowStateOnChild($item) . '" id="navbar-' . $id . '">
                        <ul class="relative pb-1">
                            ' . $this->getChildMenuItems($item) . '
                        </ul>
                    </div>
                </details>'
        . PHP_EOL;
    }

    public function iconState($item, $state = '')
    {
        return $item->isActive() ? $state : '-outlined';
    }

    public function iconChildState($item, $state = '')
    {
        return $item->hasActiveOnChild() ? $state : '-outlined';
    }

    public function getId($item)
    {
        $company_id=company_id()??admin()->id;
        $id = Str::of($item->getUrl())
                ->replace(url('/'), '-')
                ->replace('/' . $company_id, '')
                ->replace(['/', '?', '='], '-')
                ->trim('-')
                ->squish();

        return 'menu-' . $id;
    }


    public function getClass($item)
    {
        $class = 'flex items-center text-purple';

        $attributes = $item->attributes;

        if (!empty($attributes['class'])) {
            $class .= ' ' . $attributes['class'];
        }

        return $class;
    }

    public function getIcon($item)
    {
    if (empty($item->icon)) {
        return '';
    }

    $state = empty($item->getChilds()) ? $this->iconState($item) : $this->iconChildState($item);
    $icon_color = $item->isActive() || $item->hasActiveOnChild() ? 'text-white' : 'text-schemePrimary-light-gray group-hover:text-white';

    if (Str::startsWith($item->icon, 'simple-icons-') || Str::startsWith($item->icon, 'custom-')) {
        if (Str::startsWith($item->icon, 'simple-icons-')) {
            $slug = Str::replace('simple-icons-', '', $item->icon);
            $path = base_path('vendor/simple-icons/simple-icons/icons/' . $slug . '.svg');
            $icon_content = file_get_contents($path);

            $style = '';
            $styles = [];
            foreach (['width', 'height', 'stroke-width'] as $css) {
                if (!empty($item->attributes['simple-icons-' . $css])) {
                    $styles[] = $css . ':' . $item->attributes['simple-icons-' . $css] . ';';
                }
            }
            if ($styles) {
                $style = 'style="' . implode(' ', $styles) . '"';
            }
            $icon_content = Str::replace(
                'xmlns="http://www.w3.org/2000/svg"',
                'xmlns="http://www.w3.org/2000/svg" ' . $style,
                $icon_content
            );
        } else {
            $path = $this->getCustomIcon($item);
            $icon_content = file_get_contents($path);
        }

        return '<div class="flex items-center justify-center">' . $icon_content . '</div>';
    }

     return '<span class="material-icons' . $state . ' ' . $icon_color . ' text-w-[24px] text-h-[24px]  flex items-center justify-center">' . $item->icon . '</span>';
    }

    public function getChevron($item)
    {
        $isRtl = app()->isLocale('ar');
        $chevronIcon = $isRtl ? 'keyboard_arrow_left' : 'keyboard_arrow_right';

        return '<span class="chevron-icon material-icons text-w-[24px] text-h-[24px] absolute">'.$chevronIcon.'</span>' . PHP_EOL;
    }


    protected function getCustomIcon($item)
    {
        $slug = Str::replace('custom-', '', $item->icon);

        $base_path = 'public/img/icons/';

        $module_alias = '';

        if (! empty($item->properties['route'])) {
            $route = $item->properties['route'][0];

            $module_alias = explode('.', $route)[0];
        } elseif (! empty($item->properties['url'])) {
            $url_paths = explode('/', $item->properties['url']);

            $module_alias = count($url_paths) >= 1 ? $url_paths[1] : $url_paths[0];
        } elseif (! empty($item->childs[0])) {
            $route = $item->childs[0]->route[0];

            $module_alias = explode('.', $route)[0];
        }

        if (module($module_alias) != null) {
            $base_path = 'modules/' . Str::studly($module_alias) . '/Resources/assets/img/icons/';
        }

        $path = base_path($base_path . $slug . '.svg');

        if (! file_exists($path)) {
            $path = 'public/img/silkysystems-logo-black.svg';
        }

        return $path;
    }
}
