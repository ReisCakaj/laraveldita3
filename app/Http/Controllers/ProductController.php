<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{

private $products = [
    ['id' => 1,
     'emri' => 'Produkt 1',
     'cmimi' => 10.99,
     'foto' => 'https://via.placeholder.com/150'
    ],
    ['id' => 2,
     'emri' => 'Produkt 2',
     'cmimi' => 19.99,
     'foto' => 'https://via.placeholder.com/150'
     ],
    ['id' => 3,
     'emri' => 'Produkt 3',
     'cmimi' => 5.99,
     'foto' => 'https://via.placeholder.com/150'
     ],   
];
    /**
     * Display a listing of the resource.
     */
 public function index(Request $request)
    {
        $products = $this->products;

        // Search functionality
        //Shikon se  a ekziston parametri search në URL?
        // A nuk është bosh?
        if ($request->has('search') && $request->search != '') {
            $search = strtolower($request->search);
            // kalon nëpër çdo produkt
            // kthen vetëm ata që plotësojnë kushtin
            $products = array_filter($products, function($product) use ($search) {
                return str_contains(strtolower($product['emri']), $search);
            });
        }

        // Price filter
        if ($request->has('min_price') && $request->min_price != '') {
            $products = array_filter($products, function($product) use ($request) {
                return $product['cmimi'] >= $request->min_price;
            });
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $products = array_filter($products, function($product) use ($request) {
                return $product['cmimi'] <= $request->max_price;
            });
        }

        // Është një array që dërgon data te view
        return view('products.index', ['products' => $products]);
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
        $newProduct = [
            'id' => count($this->products) + 1,
            'emri' => $request->input('emri'),
            'cmimi' => $request->input('cmimi'),
            'foto' => $request->input('foto')
        ];
        return "Produkti u shtua: " . $newProduct['emri'];
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                return view('products.show', ['product' => $product]);
            }
        }
        return "Produkti nuk u gjet";
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        foreach ($this->products as $product) {
            if ($product['id'] == $id) {
                return view('products.edit', ['product' => $product]);
            }
        }
        return "Produkti nuk u gjet";   
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        return "Produkti me ID $id u update (fake)";
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        return "Produkti me ID $id u fshi (fake)";
    }
}
