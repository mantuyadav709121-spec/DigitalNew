@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">User Management</h5>
                    <small class="text-muted">Users are created through HR Employee Management</small>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Current Role</th>
                                    <th>Location</th>
                                    <th>Position Level</th>
                                    <th>Department</th>
                                    <th>Wings</th>
                                    <th>Manager</th>
                                    <th>Permissions</th>
                                    <th>Created</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                <tr>
                                    <td>
                                        <strong>{{ $user->name }}</strong>
                                        @if($user->id === auth()->id())
                                            <span class="badge bg-info ms-2">You</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @foreach($user->getAllRoles() as $role)
                                            <span class="badge bg-primary">{{ $role->display_name }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($user->getAssignmentLocation())
                                            <span class="badge bg-info">{{ $user->getAssignmentLocation()->name }}</span>
                                        @elseif($user->location)
                                            <span class="badge bg-info">{{ $user->location->name }}</span>
                                        @else
                                            <span class="text-muted">No Location</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignment = $user->assignments()->whereNull('unassigned_at')->latest()->first();
                                        @endphp
                                        @if($assignment && $assignment->post)
                                            <span class="badge bg-info">{{ $assignment->post->user }}</span>
                                        @elseif($user->hierarchy)
                                            @php
                                                $levelColors = [
                                                    'project_manager' => 'danger',
                                                    'assistant_manager' => 'warning',
                                                    'engineering_manager' => 'success',
                                                    'hr_manager' => 'primary',
                                                    'employee' => 'secondary'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $levelColors[$user->hierarchy->position_level] ?? 'secondary' }}">
                                                {{ ucwords(str_replace('_', ' ', $user->hierarchy->position_level)) }}
                                            </span>
                                        @else
                                            <span class="text-muted">No Position</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentDepartments = $user->getAssignmentDepartments();
                                        @endphp
                                        @if($assignmentDepartments && $assignmentDepartments->count() > 0)
                                            @foreach($assignmentDepartments as $department)
                                                <span class="badge bg-secondary me-1">{{ $department->name }}</span>
                                            @endforeach
                                        @elseif($user->hierarchy && $user->hierarchy->newDepartment)
                                            <span class="badge bg-secondary">{{ $user->hierarchy->newDepartment->name }}</span>
                                        @else
                                            <span class="text-muted">No Department</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentWings = $user->getAssignmentWings();
                                        @endphp
                                        @if($assignmentWings && $assignmentWings->count() > 0)
                                            @foreach($assignmentWings as $wing)
                                                <span class="badge bg-warning me-1">{{ $wing->name }}</span>
                                            @endforeach
                                        @else
                                            <span class="text-muted">No Wings</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $assignmentManagers = $user->getAssignmentManagers();
                                        @endphp
                                        @if($assignmentManagers && $assignmentManagers->count() > 0)
                                            @foreach($assignmentManagers as $manager)
                                                <span class="badge bg-success me-1">{{ $manager->name }}</span>
                                            @endforeach
                                        @elseif($user->hierarchy && $user->hierarchy->manager)
                                            <span class="badge bg-success">{{ $user->hierarchy->manager->name }}</span>
                                        @else
                                            <span class="text-muted">No Manager</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $permissions = $user->getAllPermissions();
                                        @endphp
                                        <span class="badge bg-success">{{ $permissions->count() }} permissions</span>
                                    </td>
                                    <td>{{ $user->created_at->format('d M Y') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-info">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if(auth()->user()->canAccessMenu('manage_users'))
                                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-warning">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                @if($user->id !== 1)
                                                    <button type="button" class="btn btn-sm btn-outline-success" 
                                                            data-bs-toggle="modal" data-bs-target="#changeRoleModal{{ $user->id }}">
                                                        <i class="fas fa-exchange-alt"></i>
                                                    </button>
                                                    <small class="text-muted">Delete via HR Employee Management</small>
                                                @endif
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Role Modals -->
@foreach($users as $user)
@if($user->id !== 1)
<div class="modal fade" id="changeRoleModal{{ $user->id }}" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Change Role for {{ $user->name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('users.change-role', $user) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="role_id" class="form-label">Select New Role</label>
                        <select class="form-select" name="role_id" required>
                            <option value="">Choose a role</option>
                            @php
                                $roles = \App\Models\Role::all();
                            @endphp
                            @foreach($roles as $role)
                                <option value="{{ $role->id }}" 
                                        {{ ($user->roles->first() && $user->roles->first()->id == $role->id) ? 'selected' : '' }}>
                                    {{ $role->display_name }} - {{ $role->description }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Change Role</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endforeach

@endsection
