<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;

class ProductShow extends Component
{
    public $product;

    public function mount($id){
    $this->product = Product::find($id);

    }
    public function render()
    {
        return view('livewire.products.product-show');
    }
    public function submit(){
        $products=$this->product->get();
        return to_route('products.index',compact('products'));
    }
}
