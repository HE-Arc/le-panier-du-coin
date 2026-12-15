<?php

namespace App\Http\Requests;

use App\Enums\Quartier;
use App\Enums\RequestStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDemandeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $isUpdate = $this->route('demande') !== null;

        return [
            'titre' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'budget' => ['required', 'numeric', 'decimal:0,2','min:0', 'max:999999'],
            'categorie' => ['required', Rule::exists('categories', 'id')],
            'date' => $isUpdate
                ? ['required', 'date']
                : ['required', 'date', 'after_or_equal:today'],
            'quartier' => ['required', Rule::enum(Quartier::class)],
            'statut' => [Rule::requiredIf($isUpdate), Rule::enum(RequestStatus::class)],
        ];
    }

    public function attributes(): array
    {
        return [
            'titre' => 'titre',
            'budget' => 'budget',
            'brand' => 'marque',
            'categorie' => 'catégorie',
            'etat' => 'état',
            'quartier' => 'quartier',
            'disponibilite' => 'disponibilité',
            'certification' => 'certification',
            'photos' => 'photos',
            'photos.*' => 'photo',
        ];
    }
}
