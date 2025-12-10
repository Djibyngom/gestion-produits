<?php

namespace App\Http\Controllers;

use App\Models\Produit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProduitController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    public function index()
    {
        $produits = Produit::where('user_id', auth()->id())->paginate(10);
        return view('produits.index', compact('produits'));
    }

    public function create()
    {
        return view('produits.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $imagePath = $request->file('image')->store('produits', 'public');

        Produit::create([
            'nom' => $request->nom,
            'prix' => $request->prix,
            'details' => $request->details,
            'image' => $imagePath,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('produits.index')
            ->with('success', 'Produit créé avec succès!');
    }

    public function show(Produit $produit)
    {
        $this->authorize('view', $produit);
        return view('produits.show', compact('produit'));
    }

    public function edit(Produit $produit)
    {
        $this->authorize('update', $produit);
        return view('produits.edit', compact('produit'));
    }

    public function update(Request $request, Produit $produit)
    {
        $this->authorize('update', $produit);

        $request->validate([
            'nom' => 'required|string|max:255',
            'prix' => 'required|numeric|min:0',
            'details' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->only(['nom', 'prix', 'details']);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($produit->image);
            $data['image'] = $request->file('image')->store('produits', 'public');
        }

        $produit->update($data);

        return redirect()->route('produits.index')
            ->with('success', 'Produit modifié avec succès!');
    }

    public function destroy(Produit $produit)
    {
        $this->authorize('delete', $produit);
        Storage::disk('public')->delete($produit->image);
        $produit->delete();

        return redirect()->route('produits.index')
            ->with('success', 'Produit supprimé avec succès!');
    }
}