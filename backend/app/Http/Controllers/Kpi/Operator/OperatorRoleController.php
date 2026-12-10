<?php

namespace App\Http\Controllers\Kpi\Operator;

use App\Abstracts\Http\Controller;
use App\Models\Kpi\Auth\OperatorRole;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpKernel\Exception\HttpException;

class OperatorRoleController extends Controller
{
    public function index()
    {
        return OperatorRole::with(['permissions:id,name,display_name'])->withCount(['users as user_counts','permissions as permission_counts'])->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:operator_roles,name',
            'display_name' => 'required|string',
            'description' => 'nullable|string',
            'permission_ids' => 'array',
            'permission_ids.*' => 'exists:operator_permissions,id',
        ]);

        $role = OperatorRole::create([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,
            'created_by' => auth('operator')->id(),
        ]);

        if (!empty($data['permission_ids'])) {
            $role->permissions()->sync($data['permission_ids']);
        }

        AuditLogger::log('create', 'role', $role->id, $data);

        return response()->json($role, 201);
    }

    public function update(Request $request, int $id)
    {
        /*
        if ($role->isSystem()) {
            abort(403, 'System roles cannot be modified');
        }*/
        $role = OperatorRole::findOrFail($id);

        $data = $request->validate([
            'name' => [
                'required',
                Rule::unique('operator_roles', 'name')->ignore($role->id),
            ],
            'display_name' => 'required|string',
            'description' => 'nullable|string',
            'permission_ids' => 'array',
            'permission_ids.*' => 'exists:operator_permissions,id',
        ]);

        if ($role->is_system_role) {
                abort(422, 'System role cannot be updated');
        }

        $before = $role->load('permissions')->toArray();

        $role->update([
            'name' => $data['name'],
            'display_name' => $data['display_name'],
            'description' => $data['description'] ?? null,

        ]);

        // reload the model to ensure ID is set
        $role = $role->fresh();

        if (array_key_exists('permission_ids', $data)) {
            $role->permissions()->sync($data['permission_ids']);
        }

        AuditLogger::log('update', 'role', $role->id, [
            'before' => $before,
            'after' => $role->fresh()->load('permissions'),
        ]);

        return response()->json($role);
    }

    public function destroy(int $id)
    {
        try {

            $role = OperatorRole::findOrFail($id);
            /*
            if ($role->isSystem()) {
                abort(403, 'System roles cannot be deleted');
            }

            if ($role->users()->where('enabled', true)->exists()) {
                abort(422, 'Role has active users');
            }*/

            if ($role->users()->exists()) {
                abort(422, 'Role is assigned to users and cannot be deleted');
            }

            if ($role->is_system_role) {
                abort(422, 'System role cannot be deleted');
            }

            $role->delete();

            AuditLogger::log('delete', 'role', $role->id);

            return response()->json([
                'status' => true,
                'success' => true,
                'error' => false,
                'message' => 'Operator role deleted successfully',
            ]);

        } catch (HttpException $e) {
            return response()->json([
                'status'  => false,
                'success' => false,
                'error'   => true,
                'message' => $e->getMessage(),
            ], $e->getStatusCode());
        }
    }
}
