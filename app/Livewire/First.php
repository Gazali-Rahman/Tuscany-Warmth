<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;


#[Layout('components.layouts.app')]
class First extends Component
{
    public function openInvitation()
    {
        // Tambahkan logika di sini jika perlu (misal: simpan log)

        return $this->redirectRoute('home', navigate: true);
    }
    public function render()
    {
        return view('livewire.first');
    }
}
