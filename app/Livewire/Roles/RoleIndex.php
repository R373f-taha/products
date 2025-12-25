<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Role;

use function Pest\Laravel\session;

class RoleIndex extends Component
{ public $role;
    public function render()
    { $roles=Role::with('permissions')->get();
        return view('livewire.roles.role-index',compact('roles'));
    }
    public function delete($id){

        $this->role = Role::find($id);
        $this->role->delete();
    //    return to_route('roles.index');
   // session()->flash('success','1 row deleted');
    }
}
