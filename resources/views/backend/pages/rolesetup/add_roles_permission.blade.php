@extends('backend.admin.admin_master')
@section('admin')

<div class="container mt-4">

        <form action="{{ route('role.permission.store') }}" method="post" class="row g-3" enctype="multipart/form-data">
        @csrf

        {{-- Role Selection --}}
        <div class="card mb-4 shadow-sm">
            <div class="card-body d-flex align-items-center gap-3">
                <label class="mb-0 fw-bold">Select Role:</label>

                <select name="role_id" class="form-select w-auto">
                    <option value="">Choose Role</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->id }}">{{ ucfirst($role->name) }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Global Select All --}}
        <div class="mb-3">
            <label class="fw-semibold">
                <input type="checkbox" id="selectAll"> Select All Permissions
            </label>
        </div>

        {{-- Permissions --}}
        <div class="row">
            @foreach($permissions as $group => $permissionGroup)
                <div class="col-md-4 mb-4">

                    <div class="card h-100 border-0 shadow-sm">

                        {{-- Header --}}
                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                            <span class="fw-semibold text-capitalize">{{ $group }}</span>

                            <input 
                                type="checkbox" 
                                class="check-group"
                                data-group="{{ $group }}"
                            >
                        </div>

                        {{-- Body --}}
                        <div class="card-body">

                            @foreach($permissionGroup as $permission)
                                <div class="form-check mb-2">
                                    <input 
                                        type="checkbox"
                                        name="permissions[]"
                                        value="{{ $permission->id }}"
                                        class="form-check-input permission {{ $group }}"
                                        id="perm{{ $permission->id }}"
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

        {{-- Submit --}}
        <div class="text-end">
            <button type="submit" class="btn btn-primary px-4">
                Save Permissions
            </button>
        </div>

    </form>

</div>

{{-- JS --}}
<script>
    // Global Select All
    document.getElementById('selectAll').addEventListener('change', function () {
        document.querySelectorAll('.permission').forEach(el => {
            el.checked = this.checked;
        });
    });

    // Group Select
    document.querySelectorAll('.check-group').forEach(cb => {
        cb.addEventListener('change', function () {
            let group = this.dataset.group;
            document.querySelectorAll('.' + group).forEach(el => {
                el.checked = this.checked;
            });
        });
    });
</script>

@endsection