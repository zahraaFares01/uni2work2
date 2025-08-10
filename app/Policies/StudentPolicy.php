<?php

namespace App\Policies;

use App\Models\Student;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class StudentPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['platform_admin', 'university_admin', 'employer']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Student $student): bool
    {
        // Students can view their own profile
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // University admins can view students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can view all students
        if ($user->role === 'platform_admin') {
            return true;
        }

        // Employers can view students who applied to their jobs
        if ($user->role === 'employer') {
            $employer = $user->employer;
            return $employer && $student->applications()
                ->whereHas('jobListing', function ($query) use ($employer) {
                    $query->where('employer_id', $employer->id);
                })
                ->exists();
        }

        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return in_array($user->role, ['platform_admin', 'university_admin']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Student $student): bool
    {
        // Students can update their own profile
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // University admins can update students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can update all students
        if ($user->role === 'platform_admin') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Student $student): bool
    {
        // Only platform admins can delete students
        if ($user->role === 'platform_admin') {
            return true;
        }

        // University admins can delete students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Student $student): bool
    {
        return $this->delete($user, $student);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Student $student): bool
    {
        // Only platform admins can permanently delete students
        return $user->role === 'platform_admin';
    }

    /**
     * Determine whether the user can view student skills.
     */
    public function viewSkills(User $user, Student $student): bool
    {
        return $this->view($user, $student);
    }

    /**
     * Determine whether the user can update student skills.
     */
    public function updateSkills(User $user, Student $student): bool
    {
        // Students can update their own skills
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // University admins can update skills for students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can update all student skills
        if ($user->role === 'platform_admin') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view student applications.
     */
    public function viewApplications(User $user, Student $student): bool
    {
        // Students can view their own applications
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // Employers can view applications for students who applied to their jobs
        if ($user->role === 'employer') {
            $employer = $user->employer;
            return $employer && $student->applications()
                ->whereHas('jobListing', function ($query) use ($employer) {
                    $query->where('employer_id', $employer->id);
                })
                ->exists();
        }

        // University admins can view applications for students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can view all applications
        if ($user->role === 'platform_admin') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can view student roadmap.
     */
    public function viewRoadmap(User $user, Student $student): bool
    {
        // Students can view their own roadmap
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // University admins can view roadmap for students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can view all roadmaps
        if ($user->role === 'platform_admin') {
            return true;
        }

        return false;
    }

    /**
     * Determine whether the user can update student roadmap.
     */
    public function updateRoadmap(User $user, Student $student): bool
    {
        // Students can update their own roadmap
        if ($user->role === 'student' && $user->id === $student->user_id) {
            return true;
        }

        // University admins can update roadmap for students from their university
        if ($user->role === 'university_admin') {
            $universityAdmin = $user->universityAdmin;
            return $universityAdmin && $universityAdmin->university_id === $student->university_id;
        }

        // Platform admins can update all roadmaps
        if ($user->role === 'platform_admin') {
            return true;
        }

        return false;
    }
} 