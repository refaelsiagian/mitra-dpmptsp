<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize()
    {
        $project = $this->route('project');
        return auth()->check() && auth()->user()->company && $project->company_id === auth()->user()->company->id;
    }

    public function rules()
    {
        $rules = [
            'status' => 'nullable|in:draft,published,closed',
            'type' => 'required|in:subkontrak,rantai_pasok,outsourcing,konstruksi,kso,perdagangan,distribusi',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'ruang_lingkup' => 'required|string',
            'estimated_value' => 'nullable|numeric',
            'is_budget_negotiable' => 'nullable|boolean',
            'image' => 'nullable|image|max:5120',
            'province_id' => 'required|string|max:255',
            'regency_id' => 'required|string|max:255',
            'district_id' => 'required|string|max:255',
            'village_id' => 'required|string|max:255',
            'address' => 'required|string',
            'offer_end_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) {
                    $project = $this->route('project');
                    $newDate = \Carbon\Carbon::parse($value, 'Asia/Jakarta')->startOfDay();
                    $oldDate = $project->offer_end_date ? \Carbon\Carbon::parse($project->offer_end_date, 'Asia/Jakarta')->startOfDay() : null;
                    $today = \Carbon\Carbon::now('Asia/Jakarta')->startOfDay();
                    
                    if (!$oldDate || $newDate->notEqualTo($oldDate)) {
                        if ($newDate->lte($today)) {
                            $fail('Batas penawaran yang baru minimal harus besok (H+1 dari hari diterbitkan/diedit).');
                        }
                    }
                }
            ],
            'project_start_date' => 'nullable|date|after:offer_end_date',
            'project_end_date' => 'nullable|date|after:project_start_date',
            'metrics' => 'nullable|array',
            'requirements' => 'required|array',
            'offerings' => 'required|array',
        ];

        $project = $this->route('project');
        if ($project && $project->status === 'published') {
            $rules['type'] = 'nullable|in:subkontrak,rantai_pasok,outsourcing,konstruksi,kso,perdagangan,distribusi';
            $rules['title'] = 'nullable|string|max:255';
            $rules['description'] = 'nullable|string';
            $rules['ruang_lingkup'] = 'nullable|string';
            $rules['province_id'] = 'nullable|string|max:255';
            $rules['regency_id'] = 'nullable|string|max:255';
            $rules['district_id'] = 'nullable|string|max:255';
            $rules['village_id'] = 'nullable|string|max:255';
            $rules['address'] = 'nullable|string';
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'province_id.required' => 'Provinsi wajib diisi.',
            'regency_id.required' => 'Kabupaten/Kota wajib diisi.',
            'district_id.required' => 'Kecamatan wajib diisi.',
            'village_id.required' => 'Desa/Kelurahan wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'project_start_date.after' => 'Mulai pelaksanaan tidak boleh lebih awal dari batas penawaran.',
            'project_end_date.after' => 'Selesai pelaksanaan tidak boleh lebih awal dari mulai pelaksanaan.',
        ];
    }
}
