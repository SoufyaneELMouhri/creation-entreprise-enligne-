<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateClientRequest;
use App\Http\Requests\EditClientRequest;
use App\Models\Associe;
use App\Models\Client;
use App\Models\CreationSociete;
use App\Models\Geron;
use App\Models\Gerons;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::paginate(10);
        return view('Clients.index', compact('clients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        if($request->has('avec_support')){
            return view('FormsCreateClieents.create_avec_support');
        } else{
            return view('FormsCreateClieents.create_son_support');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        DB::beginTransaction();

        try {
            $client = Client::create([
                'nom' => $request->nom,
                'prenom' => $request->prenom,
                'email' => $request->email,
                'telephone' => $request->telephone,
            ]);

            $creation = CreationSociete::create([
                'client_id' => $client->id,
                'activite_principale' => $request->activite_principale ?? null,
                'activites' => $request->activites ?? null,
                'societe1' => $request->societe1 ?? null,
                'societe2' => $request->societe2 ?? null,
                'societe3' => $request->societe3 ?? null,
                'total_parents' => $request->total_parents ?? null,
                'description' => $request->description ?? null,
            ]);

            if ($request->associe_nom) {
                foreach ($request->associe_nom as $index => $nom) {
                    $associe = new Associe();
                    $associe->creation_societe_id = $creation->id;
                    $associe->nom = $nom ?? null;
                    $associe->prenom = $request->associe_prenom[$index] ?? null;
                    $associe->type_piece = $request->associe_type_piece[$index] ?? null;
                    $associe->numero_piece = $request->associe_numero_piece[$index] ?? null;

                    if ($request->hasFile("associe_file.$index")) {
                        $file = $request->file("associe_file.$index");
                        $associe->file = $file->store('pieces_associes', 'public');
                    }

                    $associe->save();
                }
            }

            if ($request->geron_nom) {
                foreach ($request->geron_nom as $index => $nom) {
                    $geron = new Geron();
                    $geron->creation_societe_id = $creation->id;
                    $geron->nom = $nom ?? null;
                    $geron->prenom = $request->geron_prenom[$index] ?? null;
                    $geron->type_piece = $request->geron_type_piece[$index] ?? null;
                    $geron->numero_piece = $request->geron_numero_piece[$index] ?? null;

                    if ($request->hasFile("geron_file.$index")) {
                        $file = $request->file("geron_file.$index");
                        $geron->file = $file->store('pieces_gerons', 'public');
                    }

                    $geron->save();
                }
            }

            DB::commit();

            return redirect('/')->with('success', 'Client et société créés avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de l\'enregistrement: '.$e->getMessage());
        }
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
    public function edit(EditClientRequest $req)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
