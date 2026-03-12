<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Products;


class ProductsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $products = Products::all();
        return view('products.main', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('products.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       $data=$request->validate([
        'fullname'=>'required|string|max:255',
        'age'=>'required|integer|min:0',
        'tel'=> 'required|string',

       ]);
       Products::create($data);
       return redirect()->route('products.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
         $product = Products::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'fullname' => 'required|string|max:255',
            'age' => 'required|integer|min:0',
            'tel' => 'required|string',
        ]);

        $product = Products::findOrFail($id);
        $product->update($data);

        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
          $product = Products::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index');
    }
}
