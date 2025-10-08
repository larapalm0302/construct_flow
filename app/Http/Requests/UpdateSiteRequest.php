<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Haal het id van de site uit de route
        $siteId = $this->route('site')?->id ?? $this->route('site');
        return [
            'site_code' => 'required|string|max:255|unique:site,site_code,' . $siteId,
            'name' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'country' => 'required|string|size:2',
        ];
    }

    public function messages(): array
    {
        return [
            'site_code.required' => 'Een site code is verplicht.',
            'site_code.string' => 'De site code moet tekst zijn.',
            'site_code.max' => 'De site code mag maximaal 255 tekens zijn.',
            'site_code.unique' => 'Deze site code bestaat al.',
            'name.required' => 'Een naam is verplicht.',
            'name.string' => 'De naam moet tekst zijn.',
            'name.max' => 'De naam mag maximaal 255 tekens zijn.',
            'city.required' => 'Een stad is verplicht.',
            'city.string' => 'De stad moet tekst zijn.',
            'city.max' => 'De stad mag maximaal 255 tekens zijn.',
            'country.required' => 'Een landcode is verplicht.',
            'country.string' => 'De landcode moet tekst zijn.',
            'country.size' => 'De landcode moet precies 2 tekens zijn (ISO code).',
        ];
    }
}
