<?php

namespace App\View\Components;

use Illuminate\View\Component;

class StaffLayout extends Component
{
    public $title;

    public function __construct($title = 'Dashboard')
    {
        $this->title = $title;
    }

    public function render()
    {
        return view('components.staff-layout');
    }
}