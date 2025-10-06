<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\Location;
use App\Models\NewDepartment;
use App\Models\Wing;
use App\Models\User;
use App\Models\Employee;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AssignmentController extends Controller
{
    public function index()
    {
        // Get active assignments (not unassigned)
        $assignments = Assignment::with(['group', 'post', 'location', 'department', 'departments', 'wings', 'employee.employee', 'creator', 'unassignedBy'])
            ->whereNull('unassigned_at')
            ->latest()
            ->get();
            
        $groups = Group::all();
        $locations = Location::all();
        $departments = NewDepartment::where('is_active', true)->get();
        $wings = Wing::where('is_active', true)->get();
        $users = User::whereHas('employee')->get();
        
        return view('dd_menu.assignment', compact('assignments', 'groups', 'locations', 'departments', 'wings', 'users'));
    }

    public function history(Request $request)
    {
        // Get filter parameters
        $filters = [
            'group_id' => $request->get('group_id'),
            'post_id' => $request->get('post_id'),
            'location_id' => $request->get('location_id'),
            'employee_id' => $request->get('employee_id'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to'),
            'search' => $request->get('search'),
        ];

        // Build query for historical assignments
        $query = Assignment::with(['group', 'post', 'location', 'department', 'employee.employee', 'creator', 'unassignedBy'])
            ->whereNotNull('unassigned_at');

        // Apply filters
        if ($filters['group_id']) {
            $query->where('group_id', $filters['group_id']);
        }

        if ($filters['post_id']) {
            $query->where('post_id', $filters['post_id']);
        }

        if ($filters['location_id']) {
            $query->where('location_id', $filters['location_id']);
        }

        if ($filters['employee_id']) {
            $query->where('employee_id', $filters['employee_id']);
        }

        if ($filters['date_from']) {
            $query->whereDate('unassigned_at', '>=', $filters['date_from']);
        }

        if ($filters['date_to']) {
            $query->whereDate('unassigned_at', '<=', $filters['date_to']);
        }

        if ($filters['search']) {
            $query->whereHas('employee', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            })->orWhereHas('post', function($q) use ($filters) {
                $q->where('user', 'like', '%' . $filters['search'] . '%');
            })->orWhereHas('location', function($q) use ($filters) {
                $q->where('name', 'like', '%' . $filters['search'] . '%');
            });
        }

        $historicalAssignments = $query->latest('unassigned_at')->paginate(20);

        // Get filter options
        $groups = Group::all();
        $locations = Location::all();
        $users = User::whereHas('employee')->get();
        $posts = \App\Models\CreatePost::all();

        return view('dd_menu.assignment_history', compact('historicalAssignments', 'groups', 'locations', 'users', 'posts', 'filters'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'post_id' => 'required|integer|exists:user_post,id',
            'location_id' => 'required|integer|exists:locations,id',
            'wing_ids' => 'nullable|array',
            'wing_ids.*' => 'integer|exists:wings,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer|exists:new_departments,id',
            'employee_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Handle wing selection
        $wingIds = $request->wing_ids ?? [];
        
        // Remove empty values and handle "all wings" selection
        $wingIds = array_filter($wingIds, function($value) {
            return $value !== '' && $value !== null;
        });
        
        if (in_array('all', $wingIds)) {
            // Get all wing IDs
            $wingIds = \App\Models\Wing::pluck('id')->toArray();
        }

        // Handle department selection
        $departmentIds = $request->department_ids ?? [];
        
        // Remove empty values and handle "all departments" selection
        $departmentIds = array_filter($departmentIds, function($value) {
            return $value !== '' && $value !== null;
        });
        
        if (in_array('all', $departmentIds)) {
            // Get all department IDs
            $departmentIds = \App\Models\NewDepartment::pluck('id')->toArray();
        }

        // Create the assignment
        $assignment = Assignment::create([
            'group_id' => $request->group_id,
            'post_id' => $request->post_id,
            'location_id' => $request->location_id,
            'department_id' => $departmentIds[0] ?? null, // Keep first department for backward compatibility
            'employee_id' => $request->employee_id,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        // Attach multiple wings (only if wings are selected)
        if (!empty($wingIds)) {
            $assignment->wings()->attach($wingIds);
        }

        // Attach multiple departments (only if departments are selected)
        if (!empty($departmentIds)) {
            $assignment->departments()->attach($departmentIds);
        }

        // Update employee table with location_id, department_id and role_id
        $user = User::find($request->employee_id);
        if ($user && $user->employee) {
            // Find the role created for this group
            $role = Role::where('group_manager_id', $request->group_id)->first();
            
            if ($role) {
                $user->employee->update([
                    'location_id' => $request->location_id,
                    'department_id' => $request->department_id,
                    'role_id' => $role->group_manager_id, // Use group_manager_id instead of role ID
                ]);
            }
        }

        return redirect()->route('assignment.index')->with('success', 'Assignment created successfully!');
    }

    public function update(Request $request, $id)
    {
        $assignment = Assignment::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'post_id' => 'required|integer|exists:user_post,id',
            'location_id' => 'required|integer|exists:locations,id',
            'wing_ids' => 'nullable|array',
            'wing_ids.*' => 'integer|exists:wings,id',
            'department_ids' => 'nullable|array',
            'department_ids.*' => 'integer|exists:new_departments,id',
            'employee_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Handle wing selection
        $wingIds = $request->wing_ids ?? [];
        
        // Remove empty values and handle "all wings" selection
        $wingIds = array_filter($wingIds, function($value) {
            return $value !== '' && $value !== null;
        });
        
        if (in_array('all', $wingIds)) {
            // Get all wing IDs
            $wingIds = \App\Models\Wing::pluck('id')->toArray();
        }

        // Handle department selection
        $departmentIds = $request->department_ids ?? [];
        
        // Remove empty values and handle "all departments" selection
        $departmentIds = array_filter($departmentIds, function($value) {
            return $value !== '' && $value !== null;
        });
        
        if (in_array('all', $departmentIds)) {
            // Get all department IDs
            $departmentIds = \App\Models\NewDepartment::pluck('id')->toArray();
        }

        $assignment->update([
            'group_id' => $request->group_id,
            'post_id' => $request->post_id,
            'location_id' => $request->location_id,
            'department_id' => $departmentIds[0] ?? null, // Keep first department for backward compatibility
            'employee_id' => $request->employee_id,
            'description' => $request->description,
        ]);

        // Sync wings (remove old, add new, or remove all if none selected)
        if (!empty($wingIds)) {
            $assignment->wings()->sync($wingIds);
        } else {
            $assignment->wings()->detach();
        }

        // Sync departments (remove old, add new, or remove all if none selected)
        if (!empty($departmentIds)) {
            $assignment->departments()->sync($departmentIds);
        } else {
            $assignment->departments()->detach();
        }

        // Update employee table with location_id, department_id and role_id
        $user = User::find($request->employee_id);
        if ($user && $user->employee) {
            // Find the role created for this group
            $role = Role::where('group_manager_id', $request->group_id)->first();
            
            if ($role) {
                $user->employee->update([
                    'location_id' => $request->location_id,
                    'department_id' => $request->department_id,
                    'role_id' => $role->group_manager_id, // Use group_manager_id instead of role ID
                ]);
            }
        }

        return response()->json(true);
    }

    public function unassign(Request $request, $id)
    {
        $request->validate([
            'unassign_reason' => 'nullable|string|max:500',
        ]);

        $assignment = Assignment::findOrFail($id);
        
        $assignment->update([
            'unassigned_at' => now(),
            'unassigned_by' => Auth::id(),
            'unassign_reason' => $request->unassign_reason,
        ]);

        // Clear the employee's role_id when unassigning
        $user = User::find($assignment->employee_id);
        if ($user && $user->employee) {
            $user->employee->update([
                'role_id' => null, // Clear the role assignment
            ]);
        }

        return redirect()->route('assignment.index')->with('success', 'Employee unassigned successfully!');
    }

    public function destroy($id)
    {
        $assignment = Assignment::findOrFail($id);
        
        // Clear the employee's role_id before deleting the assignment
        $user = User::find($assignment->employee_id);
        if ($user && $user->employee) {
            $user->employee->update([
                'role_id' => null, // Clear the role assignment
            ]);
        }
        
        $assignment->forceDelete(); // Permanently delete
        return redirect()->route('assignment.index')->with('success', 'Assignment permanently deleted');
    }

    // AJAX method to get posts by group (excluding already assigned posts)
    public function getPostsByGroup(Request $request)
    {
        $group_id = $request->group_id;
        $excludeAssigned = $request->get('exclude_assigned', true); // Default to true for new assignments
        
        // Get all posts for the group
        $allPosts = CreatePost::where('group_id', $group_id)->get();
        
        // If we should exclude assigned posts, filter them out
        if ($excludeAssigned) {
            // Get already assigned post IDs for this group (only active assignments)
            $assignedPostIds = Assignment::where('group_id', $group_id)
                ->whereNull('unassigned_at') // Only active assignments
                ->pluck('post_id')
                ->toArray();
            
            // Filter out already assigned posts
            $availablePosts = $allPosts->reject(function ($post) use ($assignedPostIds) {
                return in_array($post->id, $assignedPostIds);
            });
            
            return response()->json($availablePosts->values());
        }
        
        // Return all posts (for edit mode)
        return response()->json($allPosts);
    }

    // AJAX method to get available employees (excluding already assigned employees)
    public function getAvailableEmployees(Request $request)
    {
        $excludeAssigned = $request->get('exclude_assigned', true); // Default to true for new assignments
        
        // Debug: Log what we're looking for
        Log::info('AssignmentController.getAvailableEmployees called', [
            'excludeAssigned' => $excludeAssigned,
            'request_data' => $request->all()
        ]);
        
        // Get employees who can be assigned (approved OR at least have básic approval)
        // Get only APPROVED employees from the system
        $allEmployees = User::whereHas('employee')->with('employee')
            ->where('approval_status', 'approved')
            ->where('is_active', true)
            ->get();
            
        // Debug: Log what employees we found
        Log::info('Found employees for assignment', [
            'total_employees' => $allEmployees->count(),
            'employees' => $allEmployees->map(function($user) {
                return [
                    'id' => $user->id,
                    'name' => $user->name,
                    'approval_status' => $user->approval_status,
                    'is_active' => $user->is_active,
                    'employee_id' => $user->employee ? $user->employee->employee_id : null
                ];
            })
        ]);
        
        // If we should exclude assigned employees, filter them out
        if ($excludeAssigned) {
            // Get already assigned employee IDs from ANY group (only active assignments)
            $assignedEmployeeIds = Assignment::whereNull('unassigned_at') // Only active assignments
                ->pluck('employee_id')
                ->toArray();
            
            // Filter out already assigned employees
            $availableEmployees = $allEmployees->reject(function ($employee) use ($assignedEmployeeIds) {
                return in_array($employee->id, $assignedEmployeeIds);
            });
            
            return response()->json($availableEmployees->values());
        }
        
        // Return all employees (for edit mode)
        return response()->json($allEmployees);
    }
}
