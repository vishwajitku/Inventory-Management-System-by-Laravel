@extends('backend.admin.admin_master')
@section('admin')

<div class="container mt-4">

    <form action="{{ route('admin.roles.update',$role->id) }}" method="POST">
        @csrf

        {{-- Header --}}
        <div class="card mb-4 border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                
                <div>
                    <h5 class="mb-0 fw-bold">Edit Role Permissions</h5>
                    <small class="text-muted">Manage permissions for this role</small>
                </div>

                <div>
                    <span class="badge bg-light text-dark border px-3 py-2">
                        {{ ucfirst($role->name) }}
                    </span>
                    <input type="hidden" name="role_id" value="{{ $role->id }}">
                </div>

            </div>
        </div>

        {{-- Global Select --}}
        <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="fw-semibold">
                <input type="checkbox" id="selectAll" class="me-1">
                Select All Permissions
            </label>

            <button type="submit" class="btn btn-primary px-4">
                Save Changes
            </button>
        </div>

        {{-- Permissions --}}
        <div class="row">
            @foreach($permissions as $group => $permissionGroup)
                <div class="col-md-4 mb-4">

                    <div class="card h-100 shadow-sm border-0">

                        {{-- Group Header --}}
                        <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize">{{ $group }}</span>

                            <!-- <input 
                                type="checkbox" 
                                class="check-group"
                                data-group="{{ $group }}"
                            > -->
                        </div>

                        {{-- Permissions --}}
                        <div class="card-body pt-2">

                            @foreach($permissionGroup as $permission)
                                <div class="form-check mb-2">
                                    <input 
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->id }}"
                                        class="form-check-input permission {{ $group }}"
                                        id="perm{{ $permission->id }}"

                                        @checked(in_array($permission->id, $assign, true))
                                    >

                                    <label class="form-check-label" for="perm{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            @endforeach

                        </div>

                    </div>

                </div>
            @endforeach
        </div>

    </form>

</div>

{{-- JS --}}
<script>
    const allCheckbox = document.getElementById('selectAll');

    // Global Select All
    allCheckbox.addEventListener('change', function () {
        document.querySelectorAll('.permission').forEach(el => {
            el.checked = this.checked;
        });

        document.querySelectorAll('.check-group').forEach(el => {
            el.checked = this.checked;
        });
    });

    // Group Select
    document.querySelectorAll('.check-group').forEach(cb => {
        cb.addEventListener('change', function () {
            let group = this.dataset.group;
            let items = document.querySelectorAll('.' + group);

            items.forEach(el => el.checked = this.checked);
        });
    });

    // Auto check group if all children selected
    document.querySelectorAll('.check-group').forEach(groupCheckbox => {
        let group = groupCheckbox.dataset.group;
        let items = document.querySelectorAll('.' + group);

        let allChecked = [...items].every(i => i.checked);
        groupCheckbox.checked = allChecked;
    });

    // Auto check global if everything selected
    let allItems = document.querySelectorAll('.permission');
    let allChecked = [...allItems].every(i => i.checked);
    allCheckbox.checked = allChecked;
</script>

@endsection