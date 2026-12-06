<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->check() && auth()->user()->company;
    }

    public function rules()
    {
        return [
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
                'after:' . \Carbon\Carbon::now('Asia/Jakarta')->startOfDay()->toDateString()
            ],
            'project_start_date' => 'nullable|date|after:offer_end_date',
            'project_end_date' => 'nullable|date|after:project_start_date',
            'metrics' => 'nullable|array',
            'requirements' => 'required|array',
            'offerings' => 'required|array',
        ];
    }

    public function messages()
    {
        return [
            'province_id.required' => 'Provinsi wajib diisi.',
            'regency_id.required' => 'Kabupaten/Kota wajib diisi.',
            'district_id.required' => 'Kecamatan wajib diisi.',
            'village_id.required' => 'Desa/Kelurahan wajib diisi.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'offer_end_date.after' => 'Batas penawaran minimal harus besok (H+1 dari hari diterbitkan/diedit).',
            'project_start_date.after' => 'Mulai pelaksanaan tidak boleh lebih awal dari batas penawaran.',
            'project_end_date.after' => 'Selesai pelaksanaan tidak boleh lebih awal dari mulai pelaksanaan.',
        ];
    }
}
