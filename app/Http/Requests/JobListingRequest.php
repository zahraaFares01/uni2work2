<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JobListingRequest extends FormRequest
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
        return [
            'employer_id' => ['required', 'exists:employers,id'],
            'title' => [
                'required', 
                'string', 
                'max:255',
                'min:5'
            ],
            'description' => [
                'required', 
                'string', 
                'min:50',
                'max:5000'
            ],
            'location' => ['required', 'string', 'max:255'],
            'job_type' => [
                'required', 
                'string', 
                Rule::in(['full_time', 'part_time', 'contract', 'internship'])
            ],
            'salary_range' => [
                'required', 
                'string', 
                'max:100',
                'regex:/^\$[\d,]+ - \$[\d,]+$|^[\d,]+ - [\d,]+$|^Competitive$|^Negotiable$/'
            ],
            'application_deadline' => [
                'required', 
                'date', 
                'after:today'
            ],
            'is_remote' => ['boolean'],
            'experience_level' => [
                'required', 
                'string', 
                Rule::in(['entry', 'mid', 'senior', 'executive'])
            ],
            'is_active' => ['boolean'],
            'requirements' => [
                'required', 
                'array', 
                'min:1'
            ],
            'requirements.skills' => [
                'nullable', 
                'array'
            ],
            'requirements.skills.*' => [
                'nullable', 
                'string', 
                'exists:skills,name'
            ],
            'requirements.experience' => [
                'nullable', 
                'string', 
                'max:500'
            ],
            'requirements.education' => [
                'nullable', 
                'string', 
                'max:500'
            ],
            'requirements.certifications' => [
                'nullable', 
                'array'
            ],
            'requirements.certifications.*' => [
                'nullable', 
                'string', 
                'max:255'
            ],
            'requirements.benefits' => [
                'nullable', 
                'array'
            ],
            'requirements.benefits.*' => [
                'nullable', 
                'string', 
                'max:255'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'employer_id.required' => 'Employer is required.',
            'employer_id.exists' => 'The selected employer does not exist.',
            'title.required' => 'Job title is required.',
            'title.min' => 'Job title must be at least 5 characters.',
            'title.max' => 'Job title cannot exceed 255 characters.',
            'description.required' => 'Job description is required.',
            'description.min' => 'Job description must be at least 50 characters.',
            'description.max' => 'Job description cannot exceed 5000 characters.',
            'location.required' => 'Job location is required.',
            'job_type.required' => 'Job type is required.',
            'job_type.in' => 'Please select a valid job type.',
            'salary_range.required' => 'Salary range is required.',
            'salary_range.regex' => 'Please enter a valid salary range format (e.g., $50,000 - $70,000).',
            'application_deadline.required' => 'Application deadline is required.',
            'application_deadline.after' => 'Application deadline must be in the future.',
            'experience_level.required' => 'Experience level is required.',
            'experience_level.in' => 'Please select a valid experience level.',
            'requirements.required' => 'Job requirements are required.',
            'requirements.min' => 'At least one requirement must be specified.',
            'requirements.skills.*.exists' => 'One or more selected skills do not exist.',
            'requirements.experience.max' => 'Experience requirements cannot exceed 500 characters.',
            'requirements.education.max' => 'Education requirements cannot exceed 500 characters.',
            'requirements.certifications.*.max' => 'Certification names cannot exceed 255 characters.',
            'requirements.benefits.*.max' => 'Benefit names cannot exceed 255 characters.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'employer_id' => 'employer',
            'application_deadline' => 'application deadline',
            'experience_level' => 'experience level',
            'requirements.skills' => 'required skills',
            'requirements.experience' => 'experience requirements',
            'requirements.education' => 'education requirements',
            'requirements.certifications' => 'certifications',
            'requirements.benefits' => 'benefits'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean salary range format
        if ($this->has('salary_range')) {
            $salaryRange = $this->salary_range;
            // Remove extra spaces and standardize format
            $salaryRange = preg_replace('/\s+/', ' ', trim($salaryRange));
            $this->merge(['salary_range' => $salaryRange]);
        }

        // Ensure requirements is an array
        if ($this->has('requirements') && !is_array($this->requirements)) {
            $this->merge(['requirements' => []]);
        }

        // Clean location
        if ($this->has('location')) {
            $this->merge([
                'location' => ucwords(strtolower(trim($this->location)))
            ]);
        }
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Http\Exceptions\HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
} 