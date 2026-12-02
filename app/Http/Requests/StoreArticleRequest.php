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
            'prix' => ['required', 'numeric', 'min:0', 'max:999999'],
            'brand' => ['required', 'string', 'max:255'],
            'negociation' => ['sometimes', 'boolean'],
            'categorie' => ['required', Rule::exists('categories', 'id')],
            'etat' => ['required', Rule::in(array_column(ArticleCondition::cases(), 'value'))],
            'quartier' => ['required', Rule::in(array_column(Quartier::cases(), 'value'))],
            'disponibilite' => ['nullable', 'string', 'max:255'],
            'certification' => ['accepted'],
        ];
    }
}
