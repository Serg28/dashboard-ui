<?php

namespace LDK\DashboardUI\Http\Livewire;

use PowerComponents\LivewirePowerGrid\Column as BaseColumn;

class Column extends BaseColumn
{
    /**
     * Alias for title() to maintain compatibility with livewire-datatables
     */
    public function label(string $label): self
    {
        return $this->title($label);
    }

    /**
     * Alias for field() to maintain compatibility with livewire-datatables
     */
    public function name(string $name): self
    {
        return $this->field($name);
    }

    /**
     * Shim for callback() to help with migration
     */
    public static function callback(string $name, callable $callback)
    {
        return static::make($name, $name);
    }
}
