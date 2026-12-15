<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\ArticleCondition;
use App\Enums\Quartier;

class SearchArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $quartiers = array_map(fn (Quartier $quartier) => $quartier->label(), Quartier::cases());

        return [
            "q" => ["nullable", "string", "max:255"],
            "categorie" => ["nullable", "array"],
            "categorie.*" => ["required", "uuid", "exists:categories,id"],
            "prix_min" => ["nullable", "numeric", "min:0"],
            "prix_max" => ["nullable", "numeric", "min:0", Rule::when($this->filled('prix_min'), 'gte:prix_min')],
            "quartier" => ["nullable", "string", Rule::in($quartiers)],
            "etat" => ["nullable", "array"],
            "etat.*" => [Rule::enum(ArticleCondition::class)],
            "tri" => ["nullable", "in:pertinence,prix,recent"],
        ];
    }
}
