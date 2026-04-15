<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobFormRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $min = $this->input('min_salary');
        $max = $this->input('max_salary');

        if ($this->method() == 'PUT') {
            return [
                'title' => 'nullable|string|max:255',
                'company_id' => 'nullable',
                'company_name' => 'nullable',
                'category_id' => 'nullable|numeric',
                'role_id' => 'nullable|numeric',
                'experience' => 'nullable',
                'education' => 'nullable',
                'vacancies' => 'nullable|string',
                'job_type' => 'nullable',
                'salary_mode' => 'nullable',
                'custom_salary' => 'nullable',
                'min_salary' => 'nullable|numeric|between:0,'.$max,
                'max_salary' => 'nullable|numeric|min:'.$min,
                'salary_type' => 'nullable',
                'deadline' => 'nullable',
                'description' => 'nullable|string',
                'apply_on' => 'nullable',
                'apply_email' => 'nullable|email',
                'apply_url' => 'nullable|url',
                'featured' => 'nullable|numeric',
                'highlight' => 'nullable|numeric',
                'is_remote' => 'nullable|numeric',
            ];
        } elseif ($this->method() == 'POST') {
            return [
                'title' => 'nullable|string|max:255',
                'company_name' => 'nullable',
                'company_id' => 'nullable',
                'category_id' => 'nullable|numeric',
                'role_id' => 'nullable|numeric',
                'experience' => 'nullable',
                'education' => 'nullable|numeric',
                'vacancies' => 'nullable|string',
                'job_type' => 'nullable',
                'salary_mode' => 'nullable',
                'custom_salary' => 'nullable',
                'min_salary' => 'nullable|numeric|between:0,'.$max,
                'max_salary' => 'nullable|numeric|min:'.$min,
                'salary_type' => 'nullable',
                'deadline' => 'nullable',
                'description' => 'nullable|string',
                'apply_on' => 'nullable',
                'apply_email' => 'nullable|email',
                'apply_url' => 'nullable|url',
                'featured' => 'nullable|numeric',
                'highlight' => 'nullable|numeric',
                'is_remote' => 'nullable|numeric',
                'location' => 'nullable',
            ];
        }
    }
}
