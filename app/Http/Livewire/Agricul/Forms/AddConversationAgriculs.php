<?php

namespace App\Http\Livewire\Agricul\Forms;

use App\Models\Agricul;
use App\Models\Agrihole;
use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;
use function auth;

class AddConversationAgriculs extends Component
{
    use WithPagination;

    public string $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function mount()
    {
    }

    public function gotoConversation(Agricul $agricul)
    {
        $user = $agricul->user;

        if (!$user) {

            $user = User::query()->create([
                'mobile' => $agricul->Mobile,
                'name' => $agricul->Name . ' ' . $agricul->Lname,
            ]);
        }

        $conv = $user->getConversationWith(auth()->user());


        $this->redirectRoute('nAgricul.edit-conversation', $conv);
    }

    public function render()
    {
        $agriculs = $this->getHoleAgriculsQuery()->with(['hole', 'agricul']);

        return view('livewire.agricul.forms.add-conversation-agriculs', [
            'agriculs' => $agriculs->paginate('12'),
        ])
            ->layout('layouts.tailwind-agricul');
    }

    public function getHoleAgriculsQuery()
    {
        $agriculs = Agrihole::query()->whereIn('hid', auth()->user()->agricul->getHoleIds());
        if ($this->search)
            $agriculs->whereIn('agid', Agricul::query()->where(fn($q) => $q->where('Name', 'like', "%$this->search%")->orWhere('Lname', 'like', "%$this->search%"))->pluck('id'));

        return $agriculs;
    }
}
