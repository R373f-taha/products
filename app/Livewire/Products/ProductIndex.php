<?php

namespace App\Livewire\Products;

use App\Models\Product;
use Livewire\Component;

class ProductIndex extends Component
{ public $product;
    public function render()
    {
        $products=Product::all();

        return view('livewire.products.product-index',compact('products'));
    }
    public function delete($id){
        $this->product=Product::find($id);
        $this->product->delete();
    return to_route('products.index');
    }

}
