<?php

namespace LDK\DashboardUI\Http\Livewire;

use PowerComponents\LivewirePowerGrid\PowerGridComponent as BasePowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;
use LDK\DashboardUI\Concerns\WithDashboardUI;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

abstract class PowerGridComponent extends BasePowerGridComponent
{
    use WithDashboardUI;

    public function setUp(): array
    {
        return [
            //
        ];
    }

    abstract public function datasource(): Builder|Collection|null;

    abstract public function fields(): PowerGridFields;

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
