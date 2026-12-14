<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ArticleCondition;
use App\Enums\Quartier;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'photos' => ['nullable', 'array', 'max:4'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png', 'max:5120'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['uuid'],
            'cover' => ['nullable', 'string', 'max:64'],
            'titre' => ['required', 'string', 'max:80'],
            'description' => ['required', 'string', 'max:2000'],
            'prix' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:999999'],
            'brand' => ['required', 'string', 'max:255'],
            'negociation' => ['sometimes', 'boolean'],
            'categorie' => ['required', Rule::exists('categories', 'id')],
            'etat' => ['required', Rule::enum(ArticleCondition::class)],
            'quartier' => ['required', Rule::enum(Quartier::class)],
            'disponibilite' => ['nullable', 'string', 'max:255'],
            'certification' => ['accepted'],
        ];
    }

    public function attributes(): array
{
    return [
        'titre' => 'titre',
        'prix' => 'prix',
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
