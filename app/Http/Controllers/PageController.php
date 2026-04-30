<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function home(Request $request): Response
    {
        $query = Product::with('category');

        if ($request->has('category_id') && $request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        return Inertia::render('Home', [
            'products' => $query->paginate(15)->withQueryString(),
            'categories' => Category::all(),
            'selectedCategory' => $request->category_id,
        ]);
    }

    public function productShow(Product $product): Response
    {
        return Inertia::render('ProductShow', [
            'product' => $product->load('category'),
        ]);
    }

    public function login(): Response
    {
        return Inertia::render('Auth/Login');
    }

    public function loginPost(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/products');
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function adminProducts(): Response
    {
        return Inertia::render('Admin/ProductIndex', [
            'products' => Product::with('category')->paginate(15),
            'categories' => Category::all(),
        ]);
    }

    public function adminProductCreate(): Response
    {
        return Inertia::render('Admin/ProductCreate', [
            'categories' => Category::all(),
        ]);
    }

    public function adminProductStore(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
        ]);

        Product::create($validated);

        return redirect('/admin/products');
    }

    public function adminProductEdit(Product $product): Response
    {
        return Inertia::render('Admin/ProductEdit', [
            'product' => $product->load('category'),
            'categories' => Category::all(),
        ]);
    }

    public function adminProductUpdate(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0.01',
            'category_id' => 'required|exists:categories,id',
        ]);

        $product->update($validated);

        return redirect('/admin/products');
    }

    public function adminProductDestroy(Product $product)
    {
        $product->delete();

        return redirect('/admin/products');
    }
}
