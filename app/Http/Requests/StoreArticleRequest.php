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
