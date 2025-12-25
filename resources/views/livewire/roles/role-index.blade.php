<div>
<div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Roles') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Manage All Your Roles') }}</flux:subheading>
    <flux:separator variant="subtle" />
</div>
<div>
 @session('succsess')
 {{ $message }}
    @endsession

{{-- <div class="mb-6">
        <a href="{{ route('users.create') }}"
           class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __('create user') }}
        </a>
    </div> --}}
    <div class="mb-6">
    <a href="{{ route('roles.create') }}"
       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition duration-200 shadow-md hover:shadow-lg">

        {{-- أيقونة الإضافة (+) --}}
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
           {{ __('Create New Role') }}
    </a>
</div>
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700  dark:text-gray-400">
           <tr>
            <th scope="col" class="px-6 py-3">ID</th>
             <th scope="col" class="px-6 py-3">Name</th>
              <th scope="col" class="px-6 py-3">Permissions</th>
               <th scope="col" class="px-6 py-3 w-80">Actions</th>
           </tr>
          <tbody>
            @foreach ($roles as $role)
            <tr class="odd:bg-white odd:dark:bg-gray-900
            eve:bg-gray-50 even:dark:bg-gray-800"></tr>
            <td class="px-6 py-2 front-medium text-gray-900 dark:text-white">{{ $role->id }}</td>
            <td class="px-6 py-2  text-gray-600 dark:text-gray-300">{{$role->name}}</td>
            {{-- <td class="px-6 py-2  text-gray-600 dark:text-gray-300">{{$role->permissions['name']  }}</td> --}}
            <td>
            @if($role->permissions)
                  @foreach ($role->permissions as $permission )
                        <flux:badge>{{$permission->name}}</flux:badge>
                  @endforeach

            @endif
        </td>
            <td class="px-6 py-2">
                <a href="{{ route('roles.edit',$role->id) }}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-blue-900">Edit

                </a>
                <button wire:click="delete({{ $role->id }})" wire:confirm="Are You Sure To Remove This Role??"  class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-red-900">Delete

                </button>
                 <a href="{{ route('roles.show',$role->id) }}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-yellow-500">Show

                </a>



    </td>

    </tr>
  @endforeach
          </tbody>
        </thead>


    </table>
   </div>
</div>

</div>
