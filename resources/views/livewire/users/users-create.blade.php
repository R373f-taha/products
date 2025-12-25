<div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Create User') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('form for create  new user') }}</flux:subheading>
    <flux:separator variant="subtle" />


<div>
    <div class="mb-6">
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __(key: 'Back to Users') }}
        </a>
    </div>


</div>
<div class="w-150">
<form wire:submit="submit" class="mt-4 space-y-6 w-150" >
    <flux:input wire:model="name" label="Name" placeholder="name" />
    <flux:input wire:model="email" label="Email" type="email" placeholder="email." />
    <flux:input wire:model="password" label="Password" type="password" placeholder="password." />
     <flux:input wire:model="confirm_password" label="Confirm_Password" type="password" placeholder="password confirmation." />
     <flux:checkbox.group wire:model="roles" label="Roles :">
     @foreach ($allRoles as $role)
         <flux:checkbox label="{{$role->name}}" value="{{$role->name}}"  />
    @endforeach

    </flux:checkbox.group>
     <flux:button variant="primary" type="submit">Submit</flux:button>
</form>
</div>
</div>
