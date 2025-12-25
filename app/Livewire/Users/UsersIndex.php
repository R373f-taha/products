<?php

namespace App\Livewire\Users;
use Illuminate\Support\Facades\Session;
use App\Models\User;
use Livewire\Component;

use function Pest\Laravel\session;

class UsersIndex extends Component
{
    public function render()
    {
        $users=User::get();

        return view('livewire.users.users-index',compact('users'));
    }




public function delete($id)
{
    $user = User::find($id);
    $user->delete();

    Session::flash('success', 'تم حذف المستخدم بنجاح'); // ✅ صحيح
    return redirect()->route('users.index');
}
}
