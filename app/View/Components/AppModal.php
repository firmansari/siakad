<?php

namespace App\View\Components;

use Illuminate\View\Component;

class AppModal extends Component
{
    public $id;
    public $title;
    public $modalSize;
    /**
     * Create a new component instance.
     *
     * @return void
     */
    public function __construct($id, $title, $modalSize = '')
    {
        $this->id = $id;
        $this->title = $title;
        $this->modalSize = $modalSize;
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return \Illuminate\Contracts\View\View|\Closure|string
     */
    public function render()
    {
        return view('components.app-modal');
    }
}
