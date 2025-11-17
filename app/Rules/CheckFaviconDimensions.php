<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class CheckFaviconDimensions implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Example: Check if the image dimensions are 32x32 pixels
        $image = getimagesize($value->getPathname()); // Using getimagesize for basic dimension check

        if ($image[0] !== 256 || $image[1] !== 256) {
            $fail('The :attribute must be a 256x256 pixel image.');
        }
    }
}
