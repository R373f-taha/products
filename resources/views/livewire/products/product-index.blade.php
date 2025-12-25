<div class="relative mb-6 w-full">
    <flux:heading size="xl" level="1">{{ __('Settings') }}</flux:heading>
    <flux:subheading size="lg" class="mb-6">{{ __('Manage your profile and account settings') }}</flux:subheading>
    <flux:separator variant="subtle" />

     <div class="mb-6 mt-5">
    <a href="{{ route('products.create') }}"
       class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition duration-200 shadow-md hover:shadow-lg">

        {{-- أيقونة الإضافة (+) --}}
        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
        </svg>
           {{ __('Create New Product') }}
    </a>
<table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400 mt-5">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700  dark:text-gray-400">
           <tr>

             <th scope="col" class="px-6 py-3">ID</th>
             <th scope="col" class="px-6 py-3">Name</th>
              <th scope="col" class="px-6 py-3">Details</th>
               <th scope="col" class="px-6 py-3 w-80">Actions</th>
           </tr>
          <tbody>
            @foreach ($products as $product)


            <tr class="odd:bg-white odd:dark:bg-gray-900
            eve:bg-gray-50 even:dark:bg-gray-800"></tr>
            <td class="px-6 py-2 front-medium text-gray-900 dark:text-white">{{ $product->id }}</td>
            <td class="px-6 py-2  text-gray-600 dark:text-gray-300">{{$product->name}}</td>
            <td class="px-6 py-2  text-gray-600 dark:text-gray-300">{{  $product->detail}}</td>
            <td class="px-6 py-2">
                <a href="{{ route('products.edit',$product->id) }}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-blue-900">Edit

                </a>
                <button wire:click="delete({{ $product->id }})" wire:confirm="Are You Sure To Remove This User??"  class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-red-900">Delete

                </button>
                 <a href="{{ route('products.show',$product->id) }}" class="cursor-pointer px-3 py-2 text-xs font-medium text-white bg-yellow-500">Show

                </a>



    </td>

    </tr>
  @endforeach
          </tbody>
        </thead>


    </table>
   </div></div>

