<?php

namespace App\Livewire\Users;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Spatie\Permission\Models\Role;

class UsersCreate extends Component
{

    public $name, $email, $password,$confirm_password,$allRoles;
    public $roles=[];
    public function mount(): void{
      $this->allRoles =Role::all();
    }
    public function render()
    {

        return view('livewire.users.users-create');
    }
    public function submit(){
        $validated=$this->validate([
            'name'=> 'required',
            'email'=> 'required|email',
            'password'=> 'required|same:"confirm_password"',
            'roles'=>'required'
        ]);

        $user=User::create([
            'name'=> $this->name,
            'email'=> $this->email,
            'password'=>Hash::make($this->password),
        ]);
        $user->syncRoles($this->roles);
        return to_route('users.index')->with('success','user created');
    }
}
