<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Table;
use App\Models\TableSession;

class TableMap extends Component
{
    public $selectedTableId = null;
    public $selected = null;

    public function selectTable($tableId)
    {
        if ($this->selectedTableId === $tableId) {
            $this->selectedTableId = null;
            $this->selected = null;
        } else {
            $this->selectedTableId = $tableId;
            $this->selected = Table::with(['activeSession.orders'])->find($tableId);
        }
    }

    public function closeSession($tableId)
    {
        $table = Table::find($tableId);
        if ($table && $table->activeSession) {
            $table->activeSession->update(['closed_at' => now()]);
            $table->update(['status' => 'dirty']);
        }
        $this->selectedTableId = null;
        $this->selected = null;
    }

    public function updateTableStatus($tableId, $status)
    {
        Table::where('id', $tableId)->update(['status' => $status]);
        if ($this->selectedTableId === $tableId) {
            $this->selected = Table::with(['activeSession.orders'])->find($tableId);
        }
    }

    public function render()
    {
        $tables = Table::where('is_active', true)
                       ->with(['activeSession.orders'])
                       ->get()
                       ->groupBy('location');

        return view('livewire.table-map', compact('tables'));
    }
}
