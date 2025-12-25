<div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Create Role') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('form for create  new role') }}</flux:subheading>
    <flux:separator variant="subtle" />


<div>
    <div class="mb-6">
        <a href="{{ route('roles.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="bbbround" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __(key: 'Back to Users') }}
        </a>
    </div>


</div>
<div class="w-150">
<form wire:submit="submit" class="mt-4 space-y-6 w-150" >
    <flux:input wire:model="name" label="Name" placeholder="name" />
    <flux:checkbox.group wire:model="permissions" label="Permissions :">
     @foreach ($allPermissions as $permission)
         <flux:checkbox label="{{$permission->name}}" value="{{$permission->name}}"  />
    @endforeach

    </flux:checkbox.group>
     <flux:button variant="primary" type="submit">Submit</flux:button>
</form>
</div>
</div>
