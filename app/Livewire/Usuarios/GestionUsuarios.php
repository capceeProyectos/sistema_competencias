<?php

namespace App\Livewire\Usuarios;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class GestionUsuarios extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editingId = null;

    public $name, $email, $password;

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->editingId,
            'password' => $this->editingId ? 'nullable|min:8' : 'required|min:8',
        ];
    }

    public function render()
    {
        $usuarios = User::where('name', 'like', "%{$this->search}%")
            ->orWhere('email', 'like', "%{$this->search}%")
            ->orderBy('name')
            ->paginate(10);

        return view('livewire.usuarios.gestion-usuarios', compact('usuarios'));
    }

    public function crear()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function guardar()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        User::updateOrCreate(['id' => $this->editingId], $data);

        $this->showModal = false;
        $this->resetForm();
        session()->flash('mensaje', $this->editingId ? 'Usuario actualizado.' : 'Usuario creado correctamente.');
    }

    public function editar($id)
    {
        $usuario = User::findOrFail($id);
        $this->editingId = $usuario->id;
        $this->name = $usuario->name;
        $this->email = $usuario->email;
        $this->password = '';
        $this->showModal = true;
    }

    public function eliminar($id)
    {
        User::findOrFail($id)->delete();
        session()->flash('mensaje', 'Usuario eliminado.');
    }

    public function cerrarModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->editingId = null;
        $this->name = $this->email = $this->password = '';
        $this->resetValidation();
    }
}