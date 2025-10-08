<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectsRequest extends FormRequest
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
        // Haal het id van het project uit de route
        $projectId = $this->route('project')?->id ?? $this->route('project');
        return [
            'project_code' => 'required|string|max:255|unique:construct,project_code,' . $projectId,
            'name' => 'required|string|max:255',
            'status' => 'required|in:planned,active,on_hold,completed,cancelled',
            'start_date' => 'required|date',
        ];
    }

    public function messages(): array
    {
        return [
            'project_code.required' => 'Een project code is verplicht.',
            'project_code.string' => 'De project code moet tekst zijn.',
            'project_code.max' => 'De project code mag maximaal 255 tekens zijn.',
            'project_code.unique' => 'Deze project code bestaat al.',
            'name.required' => 'Een projectnaam is verplicht.',
            'name.string' => 'De projectnaam moet tekst zijn.',
            'name.max' => 'De projectnaam mag maximaal 255 tekens zijn.',
            'status.required' => 'Een status is verplicht.',
            'status.in' => 'De status moet één van de volgende zijn: gepland, actief, on hold, voltooid, geannuleerd.',
            'start_date.required' => 'Een startdatum is verplicht.',
            'start_date.date' => 'De startdatum moet een geldige datum zijn.',
        ];
    }
}
