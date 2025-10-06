<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ManagerAssignment;
use App\Models\Group;
use App\Models\CreatePost;
use App\Models\User;
use App\Models\Assignment;
use App\Models\Employee;
use Illuminate\Support\Facades\Auth;

class ManagerAssignmentController extends Controller
{
    public function index()
    {
        $managerAssignments = ManagerAssignment::with(['group', 'managerGroup', 'post', 'employee.employee', 'manager.employee', 'creator'])->latest()->get();
        $groups = Group::all();
        return view('dd_menu.manager_assignment', compact('managerAssignments', 'groups'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'employee_id' => 'required|integer|exists:users,id',
            'manager_group_id' => 'required|string|exists:groups,group_id',
            'manager_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Check if employee is assigned to the selected group
        $employeeAssignment = Assignment::where('group_id', $request->group_id)
            ->where('employee_id', $request->employee_id)
            ->first();

        if (!$employeeAssignment) {
            return redirect()->back()->with('error', 'Employee is not assigned to this group.');
        }

        // Check if manager is assigned to the manager group
        $managerAssignment = Assignment::where('group_id', $request->manager_group_id)
            ->where('employee_id', $request->manager_id)
            ->first();

        if (!$managerAssignment) {
            return redirect()->back()->with('error', 'Manager is not assigned to the selected manager group.');
        }

        // Check if trying to assign employee as their own manager
        if ($request->employee_id == $request->manager_id) {
            return redirect()->back()->with('error', 'Employee cannot be their own manager.');
        }

        // Check for duplicate assignment (same employee-manager combination)
        $existingAssignment = ManagerAssignment::where('group_id', $request->group_id)
            ->where('employee_id', $request->employee_id)
            ->where('manager_id', $request->manager_id)
            ->first();

        if ($existingAssignment) {
            return redirect()->back()->with('error', 'This employee is already assigned to this manager for this group.');
        }

        $managerAssignment = ManagerAssignment::create([
            'group_id' => $request->group_id,
            'post_id' => null, // No post dependency
            'employee_id' => $request->employee_id,
            'manager_group_id' => $request->manager_group_id,
            'manager_id' => $request->manager_id,
            'description' => $request->description,
            'created_by' => Auth::id(),
        ]);

        return redirect()->route('manager_assignment.index')->with('success', 'Manager assigned successfully!');
    }

    public function update(Request $request, $id)
    {
        $managerAssignment = ManagerAssignment::findOrFail($id);

        $request->validate([
            'group_id' => 'required|string|exists:groups,group_id',
            'employee_id' => 'required|integer|exists:users,id',
            'manager_group_id' => 'required|string|exists:groups,group_id',
            'manager_id' => 'required|integer|exists:users,id',
            'description' => 'nullable|string',
        ]);

        // Similar validation logic as in store method
        if ($request->employee_id == $request->manager_id) {
            return response()->json(['error' => 'Employee cannot be their own manager.'], 400);
        }

        $managerAssignment->update([
            'group_id' => $request->group_id,
            'post_id' => null,
            'employee_id' => $request->employee_id,
            'manager_group_id' => $request->manager_group_id,
            'manager_id' => $request->manager_id,
            'description' => $request->description,
        ]);

        return response()->json(true);
    }

    public function destroy($id)
    {
        $managerAssignment = ManagerAssignment::findOrFail($id);
        $managerAssignment->delete();
        return redirect()->route('manager_assignment.index')->with('success', 'Manager assignment deleted successfully');
    }

    // AJAX method to get employees by group (allowing multiple manager assignments)
    public function getEmployeesByGroup(Request $request)
    {
        $group_id = $request->group_id;
        
        // Get all employees assigned to this group (only active assignments)
        $allEmployees = Assignment::where('group_id', $group_id)
            ->whereNull('unassigned_at') // Only active assignments
            ->with(['employee.employee', 'employee' => function($query) {
                $query->where('approval_status', 'approved')
                      ->where('is_active', true);
            }])
            ->get()
            ->map(function($assignment) {
                return $assignment->employee;
            })
            ->filter()
            ->values();
        
        // Return all employees (allowing multiple manager assignments)
        return response()->json($allEmployees);
    }

    // AJAX method to get potential managers by group
    public function getManagersByGroup(Request $request)
    {
        $group_id = $request->group_id;
        
        $managers = Assignment::where('group_id', $group_id)
            ->with(['employee.employee', 'employee' => function($query) {
                $query->where('approval_status', 'approved')
                      ->where('is_active', true);
            }])
            ->get()
            ->map(function($assignment) {
                return $assignment->employee;
            })
            ->filter()
            ->values();
        
        return response()->json($managers);
    }

    // AJAX method to get parent group for manager group dropdown
    public function getParentGroup(Request $request)
    {
        $employee_group_id = $request->employee_group_id;
        
        // Convert group_id to integer for proper numeric comparison
        $employee_group_id_int = (int) $employee_group_id;
        
        // Get all groups with group_id less than the selected group's group_id
        // This will show only higher-level groups (lower group_id values)
        $parentGroups = Group::whereRaw('CAST(group_id AS UNSIGNED) < ?', [$employee_group_id_int])
            ->orderByRaw('CAST(group_id AS UNSIGNED) ASC') // Show highest level first (lowest group_id)
            ->get();
        
        return response()->json($parentGroups);
    }
}
