@push('scripts_start'), 
    <script>
        let allPermissions = "{{ $allPermissionsIds ?? NULL }}"
        let readPermissions = "{{ $readPermissionsIds ?? NULL }}"
        let createPermissions = "{{ $createPermissionsIds ?? NULL }}"
        let updatePermissions = "{{ $updatePermissionsIds ?? NULL }}"
        let deletePermissions = "{{ $deletePermissionsIds ?? NULL }}"
        let readClientPortal = "{{ $readClientPortal ?? NULL }}"
        let readAdminPortal = "{{ $readAdminPortal ?? NULL}}"
        let rolePermissions = "{{ isset($role) ? $role->permissions->pluck('id') : NULL }}"
    </script>
@endpush