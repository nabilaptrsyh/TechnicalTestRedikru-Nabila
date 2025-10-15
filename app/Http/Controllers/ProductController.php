<?php

namespace App\Http\Controllers;

use App\Repositories\ProductRepository;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ProductController extends Controller
{
    protected ProductRepository $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $page = max(1, (int) $request->query('page', 1));
        $perPage = 6;
        $result = $this->repo->paginate($perPage, $page);

        return view('products.index', ['products' => $result['data'], 'total' => $result['total'], 'per_page' => $result['per_page'], 'current_page' => $result['current_page']]);
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product = $this->repo->create($data);

        return redirect()->route('products.show', $product->id)->with('success', 'Product created');
    }

    public function show($id)
    {
        $product = $this->repo->find((int) $id);
        if (! $product) {
            abort(404);
        }
        return view('products.show', ['product' => $product]);
    }

    public function edit($id)
    {
        $product = $this->repo->find((int) $id);
        if (! $product) abort(404);
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product = $this->repo->update((int) $id, $data);
        if (! $product) abort(404);

        return redirect()->route('products.show', $product->id)->with('success', 'Product updated');
    }

    public function destroy($id)
    {
        $this->repo->delete((int) $id);
        return redirect()->route('products.index')->with('success', 'Product deleted');
    }
}
