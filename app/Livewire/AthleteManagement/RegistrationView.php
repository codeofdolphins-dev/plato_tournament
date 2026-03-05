<?php

namespace App\Livewire\AthleteManagement;

use Livewire\Component;
use App\Models\Registration;

class RegistrationView extends Component
{
    public $registration;

    public function mount($id)
    {
        $this->registration = Registration::with([
            'athlete',
            'team',
            'tournament'
        ])->findOrFail($id);
    }

    public function approve()
    {
        $this->registration->status = 'approved';
        $this->registration->approved_at = now();
        $this->registration->approved_by = auth()->id();
        $this->registration->save();

        session()->flash('success','Registration Approved Successfully.');
    }

    public function reject()
    {
        $this->registration->status = 'rejected';
        $this->registration->save();

        session()->flash('error','Registration Rejected.');
    }

    public function render()
    {
        return view('livewire.athletes-management.registration-view');
    }
}