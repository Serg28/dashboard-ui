<?php

namespace LDK\DashboardUI\Concerns;

/**
 * Livewire methods
 */
trait WithDashboardUI
{
    public function reloadWindow()
    {
        if (method_exists($this, 'dispatch')) {
            $this->dispatch('windowReload');
        } else {
            $this->dispatchBrowserEvent('windowReload');
        }
    }
}
