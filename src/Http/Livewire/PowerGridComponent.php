<?php

namespace LDK\DashboardUI\Http\Livewire;

use PowerComponents\LivewirePowerGrid\PowerGridComponent as BasePowerGridComponent;
use LDK\DashboardUI\Concerns\WithDashboardUI;
use Akhaled\LivewireSweetalert\Confirm;
use Akhaled\LivewireSweetalert\Toast;
use Akhaled\LivewireSweetalert\Fire;
use Illuminate\Database\Eloquent\Builder;

abstract class PowerGridComponent extends BasePowerGridComponent
{
    use WithDashboardUI, Confirm, Toast, Fire;

    public function setUp(): array
    {
        return [
            //
        ];
    }

    abstract public function datasource(): ?Builder;

    abstract public function columns(): array;

    public function filters(): array
    {
        return [];
    }

    public function actions($row): array
    {
        return [];
    }
}
