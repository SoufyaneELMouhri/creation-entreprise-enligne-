<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Client
            'client.nom' => 'required|string|max:255',
            'client.prenom' => 'required|string|max:255',
            'client.email' => 'required|email|unique:clients,email',
            'client.telephone' => 'required|string|max:20|regex:/^[0-9+\-\s]+$/',

            // Société
            'societe.activite_principale' => 'nullable|string|max:255',
            'societe.activites' => 'nullable|string',
            'societe.societe1' => 'nullable|string|max:255',
            'societe.societe2' => 'nullable|string|max:255',
            'societe.societe3' => 'nullable|string|max:255',
            'societe.total_parents' => 'nullable|integer|min:0',
            'societe.description' => 'nullable|string',

            // Associés
            'associes' => 'nullable|array|min:1',
            'associes.*.nom' => 'nullable|string|max:255',
            'associes.*.prenom' => 'nullable|string|max:255',
            'associes.*.type_piece' => 'nullable|in:CIN,Passport,Permis',
            'associes.*.numero_piece' => 'nullable|string|max:50',
            'associes.*.file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',

            // Gérons
            'gerons' => 'nullable|array|min:1',
            'gerons.*.nom' => 'nullable|string|max:255',
            'gerons.*.prenom' => 'nullable|string|max:255',
            'gerons.*.type_piece' => 'nullable|in:CIN,Passport,Permis',
            'gerons.*.numero_piece' => 'nullable|string|max:50',
            'gerons.*.file' => 'nullable|file|mimes:jpg,png,pdf|max:2048',
            
        ];
    }
}
