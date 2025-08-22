<?php

namespace App\Http\Controllers;

use App\Models\cr;
use App\Models\servicios;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class Empresa extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $listado['servicios'] = servicios::paginate(4);

        return view('Empresa.catalogo.catalogo' , $listado);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //Accede a .blade.php de la vista para crear los empleados
       return view('Empresa.admin.admin');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //estta resive los datos ingresados en el ormulario
        // $datosServisios = request()->all();
        $datosServisios = request()->except('_token');
        
        if ($request->hasFile('Foto')){
            $datosServisios['Foto']=$request->file('Foto')->store('upload' , 'public');
        }
        servicios::insert($datosServisios);
        // return response()->json($datosServisios);
        return redirect('/catalogo') >with('mesaje' , 'Registro ingresado con exito' );
    }

    /**
     * Display the specified resource.
     */
    public function show(servicios $cr)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $Servicio = servicios::findOrFail($id);
        return view('Empresa.admin.editar' , compact('Servicio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request , $id)
    {
        //
        
        $datosServisios =  request()->except(['_token', '_method']);
        // Verifica que el usuario selecciono otra nueva foto, en caso verdadero lo carga

        if($request->hasFile('Foto')){
            $datosServisios['Foto']=$request->file('Foto')->store('uploads' . 'public');
        }

        // si no selecciona una nueva foto sigue con la que ya tenia anterior mento
        servicios::where('id' , '=' , $id)->update($datosServisios);

        $servicios = servicios::findOrFail($id);
        
        return view('empresa.catalogo.catalogo' , compact('servicios'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $servicio = servicios::findOrFail($id);
        
        if(Storage::delete('public/' . $servicio->Fotos)){
            servicios::destroy($id);
        }


        return redirect('/catalogo')->with('mesaje' , 'Registroeliminado exitosamente');
    }
}
