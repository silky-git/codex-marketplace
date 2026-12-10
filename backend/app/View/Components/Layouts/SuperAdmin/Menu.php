<?php

namespace App\View\Components\Layouts\SuperAdmin;

use App\Abstracts\View\Component;

class Menu extends Component
{
    /** array */
    public $companies = [];

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|string
     */
    public function render()
    {

        return view('components.layouts.superAdmin.menu');
    }

    public function getCompanies()
    {
        if ($user = admin()) {
            $companies = $user->name;
        } else {
            $companies = [];
        }

        return $companies;
    }
}
