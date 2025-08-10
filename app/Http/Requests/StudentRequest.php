<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentRequest extends FormRequest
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
        $studentId = $this->route('student');
        
        return [
            'user_id' => ['required', 'exists:users,id'],
            'university_id' => ['required', 'exists:universities,id'],
            'phone' => [
                'required', 
                'string', 
                'max:20',
                'regex:/^[\+]?[1-9][\d]{0,15}$/'
            ],
            'location' => ['required', 'string', 'max:255'],
            'graduation_year' => [
                'required', 
                'integer', 
                'min:' . now()->year,
                'max:' . (now()->year + 10)
            ],
            'degree_type' => [
                'required', 
                'string', 
                Rule::in(['associate', 'bachelor', 'master', 'phd'])
            ],
            'major' => ['required', 'string', 'max:255'],
            'gpa' => [
                'nullable', 
                'numeric', 
                'min:0.0', 
                'max:4.0',
                'regex:/^\d+(\.\d{1,2})?$/'
            ],
            'bio' => ['nullable', 'string', 'max:1000'],
            'profile_picture' => [
                'nullable', 
                'image', 
                'mimes:jpeg,png,jpg,gif', 
                'max:2048'
            ],
            'resume_url' => [
                'nullable', 
                'url', 
                'max:255'
            ],
            'linkedin_url' => [
                'nullable', 
                'url', 
                'max:255',
                'regex:/^https?:\/\/(www\.)?linkedin\.com\/in\/[\w\-_À-ÿ%]+\/?$/'
            ],
            'social_links' => [
                'nullable', 
                'array'
            ],
            'social_links.*' => [
                'nullable', 
                'url', 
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
            'user_id.required' => 'User ID is required.',
            'user_id.exists' => 'The selected user does not exist.',
            'university_id.required' => 'University is required.',
            'university_id.exists' => 'The selected university does not exist.',
            'phone.required' => 'Phone number is required.',
            'phone.regex' => 'Please enter a valid phone number.',
            'location.required' => 'Location is required.',
            'graduation_year.required' => 'Graduation year is required.',
            'graduation_year.min' => 'Graduation year must be in the future.',
            'graduation_year.max' => 'Graduation year cannot be more than 10 years in the future.',
            'degree_type.required' => 'Degree type is required.',
            'degree_type.in' => 'Please select a valid degree type.',
            'major.required' => 'Major is required.',
            'gpa.numeric' => 'GPA must be a number.',
            'gpa.min' => 'GPA cannot be negative.',
            'gpa.max' => 'GPA cannot exceed 4.0.',
            'gpa.regex' => 'GPA must have up to 2 decimal places.',
            'profile_picture.image' => 'Profile picture must be an image.',
            'profile_picture.mimes' => 'Profile picture must be a JPEG, PNG, JPG, or GIF.',
            'profile_picture.max' => 'Profile picture cannot exceed 2MB.',
            'resume_url.url' => 'Resume URL must be a valid URL.',
            'linkedin_url.url' => 'LinkedIn URL must be a valid URL.',
            'linkedin_url.regex' => 'Please enter a valid LinkedIn profile URL.',
            'social_links.array' => 'Social links must be an array.',
            'social_links.*.url' => 'Each social link must be a valid URL.'
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'user_id' => 'user',
            'university_id' => 'university',
            'graduation_year' => 'graduation year',
            'degree_type' => 'degree type',
            'profile_picture' => 'profile picture',
            'resume_url' => 'resume URL',
            'linkedin_url' => 'LinkedIn URL',
            'social_links' => 'social links'
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Clean phone number
        if ($this->has('phone')) {
            $this->merge([
                'phone' => preg_replace('/[^0-9+]/', '', $this->phone)
            ]);
        }

        // Clean LinkedIn URL
        if ($this->has('linkedin_url') && $this->linkedin_url) {
            $linkedinUrl = $this->linkedin_url;
            if (!str_starts_with($linkedinUrl, 'http')) {
                $linkedinUrl = 'https://' . $linkedinUrl;
            }
            $this->merge(['linkedin_url' => $linkedinUrl]);
        }

        // Clean resume URL
        if ($this->has('resume_url') && $this->resume_url) {
            $resumeUrl = $this->resume_url;
            if (!str_starts_with($resumeUrl, 'http')) {
                $resumeUrl = 'https://' . $resumeUrl;
            }
            $this->merge(['resume_url' => $resumeUrl]);
        }
    }
} 