<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UsersEdit extends Component
{ public $name,$user, $email, $password,$confirm_password,$allRoles;
    public $roles=[];
    public function render()
    {
        return view('livewire.users.users-edit');
    }
    public function submit(){
        $validated=$this->validate([
          'name'=> 'String',
            'email'=> 'required|email',

        ]);
       // $this->user->update($validated);
       $this->user->name=$this->name;
       $this->user->email=$this->email;

        $this->user->password=Hash::make($this->password);

        $this->user->save();
      $this->user->syncRoles($this->roles);
        return to_route('users.index')->with('success','updated successfully');
    }
    public function mount($id){
        $this->user = User::find($id);
        $this->allRoles=Role::all();
        $this->name = $this->user->name;
        $this->email = $this->user->email;
        $this->password = '';
        $this->roles=$this->user->roles()->pluck('name');


    }

}
