<?php

namespace App\Http\Controllers;
use App\Models\Producto; 
use App\Models\Categoria;
use Illuminate\Http\Request;
class ProductoController extends Controller
{

    public function index()
    {
        $productos=Producto::with('categoria')->get(); 
        return view('productos.index',compact('productos'));
    }

    
    public function create()
    {
        $categorias=Categoria::all();
        return view('productos.create',compact('categorias'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'nombre'=>'required',
            'precio'=>'required|numeric',
            'categoria_id'=>'required'
        ]);
    }

    
    public function show(string $id)
    {
        
    }

    
    public function edit(string $id)
    {
        $producto=Producto::findOrfall($id);
        $categorias=Categoria::all();
        return view('productos.edit',compact('producto','categorias'));
    }

    
    public function update(Request $request, string $id)
    {
        $producto=Producto::findOrfall($id);
        $producto->update($request->all());
        return redirect()->route('productos.index');
    }

   
    public function destroy(string $id)
    {
      Producto::destroy($id);
      return redirect()->route('productos.index');  
    }
}
