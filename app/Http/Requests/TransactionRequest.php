<?php

namespace App\Http\Requests;

use App\Support\Money;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TransactionRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'category_id' => ['bail', 'required', 'integer',
                Rule::exists('categories', 'id')->where('user_id', $this->user()->id)],
            'amount' => Money::rules(),
            'date' => ['bail', 'required', 'date_format:Y-m-d', 'after_or_equal:1900-01-01', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:255'],
            'tags' => ['bail', 'nullable', 'string', 'max:200', function (string $key, string $value, Closure $fail) {
                if ($this->tagNames()->contains(fn ($tag) => mb_strlen($tag) > 30)) {
                    $fail('Каждый тег может содержать до 30 символов.');
                }
            }],
        ];
    }

    public function tagNames(): Collection
    {
        return collect(explode(',', $this->input('tags') ?? ''))->map(fn ($tag) => trim($tag))
            ->reject(fn ($tag) => $tag === '')->uniqueStrict();
    }
}
