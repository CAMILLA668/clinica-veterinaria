<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CertificateRquest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
          $fileRule = $this->isMethod('post') 
                ? ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048']
                : ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'];
        return [
         'animal_id'             =>['required', 'exists:animals,id'],
         'title'                 =>['required', 'string', 'max:255'],
         'issue_date'            =>['required', 'date', 'before_or_equal:today'],
         'file_path'             => $fileRule,
         'notes'                 =>['nullable', 'string', 'max:1000'],   
        ];
    }
    public function messages(): array
    {
        return [
            'animal_id.required'        => 'Selecione o paciente (animal).',
            'animal_id.exists'          => 'O paciente selecionado é inválido.',
            'issue_date.required'       => 'Informe a data de criação do atestado.',
            'issue_date.before_or_equal'     => 'A data do atestado não pode ser futura.',
            'issue_date.date'            =>      'Informe uma data válida.',
            'title.required' => 'Informe o título do atestado.',
            'title.string' => 'O título do atestado deve ser um texto.',
            'title.max' => 'O título não pode exceder 255 caracteres.',
            'file_path.required' => 'O arquivo do atestado é obrigatório.',
            'file_path.file' => 'O arquivo enviado é inválido.',
            'file_path.mimes' => 'O arquivo deve ser um documento PDF ou imagem (JPG, JPEG, PNG).',
            'file_path.max' => 'O arquivo não pode exceder 5 MB.',
            'notes.string' => 'As observções devem ser texto',
            'notes.max' => 'As observações não podem exceder 1000 caracteres.'

        ];
    }

}