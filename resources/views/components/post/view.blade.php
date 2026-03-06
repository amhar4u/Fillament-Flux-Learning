<?php

use Livewire\Component;


new class extends Component {
    public $amhar = "Amhar";
    public function render()
    {
        return view('components.post.view', [
            'amhar' => $this->amhar
        ])->layout('layouts.app')
            ->layoutData([
                'title' => 'View Posts',
            ]);
    }
};
?>

<div>
    {{-- Be present above all else. - Naval Ravikant --}}
    <flux:heading>{{ $amhar }}</flux:heading>
    <flux:text class="mt-2">This information will be displayed publicly.</flux:text>
</div>