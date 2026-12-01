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
        return [
            "q" => ["nullable", "string", "max:255"],
            "categorie" => ["nullable", "array"],
            "categorie.*" => ["nullable", "exists:categories,id"],
            "prix_min" => ["nullable", "numeric", "min:0"],
            "prix_max" => ["nullable", "numeric", "min:0"],
            "quartier" => ["nullable", "string"],
            "etat" => ["nullable", "array"],
            "etat.*" => ["string", Rule::in(array_column(ArticleCondition::cases(), "value"))],
            "tri" => ["nullable", "in:pertinence,prix"],
        ];
    }
}
