<div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Settings') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Manage your profile and account settings') }}</flux:subheading>
    <flux:separator variant="subtle" />
      <div class="mb-6">
        <div class="mb-6">
       <a href="{{ route('products.index') }}"
           class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            {{ __(key: 'Back to Products') }}
        </a>
        <p><strong>Name  : </strong>{{ $product->name }}</p>
        <p><strong>Email : </strong>{{ $product->email }}</p>
        <p><strong>Id : </strong>{{ $product->id }}</p>

    </div>
<div class="w-150">

</div>
</div>

