<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class AdminTable extends Component
{
    public function render(): View|Closure|string
    {
        return view('components.admin-table');
    }
}
