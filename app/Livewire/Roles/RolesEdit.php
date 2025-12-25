<?php

namespace App\Livewire\Roles;

use Livewire\Component;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesEdit extends Component
{  public $role,$name,$permissions,$allPermissions;

    public function mount($id){
     $this->role=Role::find($id);
     $this->name=$this->role->name;
     $this->permissions=$this->role->permissions->pluck('name');
     $this->allPermissions=Permission::all();
    }
    public function render()
    {
        return view('livewire.roles.roles-edit');
    }

    public function submit(){
     $this->validate([
        'name'=>'string',

     ]);
     $this->role->name=$this->name;

     $this->role->save();
     $this->role->syncPermissions($this->permissions);

     return to_route('roles.index');
    }
}
