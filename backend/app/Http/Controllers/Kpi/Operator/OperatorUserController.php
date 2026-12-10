<?php

namespace App\Http\Controllers\Kpi\Operator;

use App\Abstracts\Http\Controller;
use App\Models\Kpi\Auth\Operator;
use App\Services\AuditLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class OperatorUserController extends Controller
{
    /**
     * Create operator user
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'             => 'required|string',
            'username'         => 'required|string|unique:operator_users,username',
            'email'            => 'required|email|unique:operator_users,email',
            'password'         => 'required|string|min:8',
            'operator_role_id' => 'required|exists:operator_roles,id',
            'tenant_ids' => 'required|array',
            'tenant_ids.*' => 'exists:companies,id',
            'enabled' => 'sometimes|boolean',
        ]);

        $user = Operator::create([
            'name'             => $data['name'],
            'username'         => $data['username'],
            'email'            => $data['email'],
            'password'         => Hash::make($data['password']),
            'operator_role_id' => $data['operator_role_id'],
            'enabled'          => $data['enabled'] ?? true,
        ]);

        if (!empty($data['tenant_ids'])) {
            $user->companies()->sync($data['tenant_ids']);
        }

        AuditLogger::log('create', 'operator_user', $user->id, $data);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Operator user created successfully',
            'data' => $user
        ]);
        

    }

    /**
     * Update operator user
     */
    public function update(Request $request, int $id)
    {
        $operator = Operator::findOrFail($id);
        logger()->info('Updating operator user ID: ' . $id, ['request_data' => $request->all()]);
        $data = $request->validate([
            'name' => 'sometimes|required|string',

            'username' => [
                'sometimes',
                'required',
                Rule::unique('operator_users', 'username')->ignore($operator->id),
            ],

            'email' => [
                'sometimes',
                'required',
                'email',
                Rule::unique('operator_users', 'email')->ignore($operator->id),
            ],
            'password' => 'sometimes|required|string|min:8',

            'operator_role_id' => 'sometimes|required|exists:operator_roles,id',

            'tenant_ids'       => 'sometimes|required|array',
            'tenant_ids.*'     => 'exists:companies,id',
            'enabled' => 'sometimes|boolean',

        ]);

        logger()->info('Updating operator user ID: ' . $id, ['data' => $data]);
        logger()->info('Current operator data', ['operator' => $operator]);

        $before = $operator->getOriginal();

        DB::transaction(function () use ($operator, $data) {

            // Update operator fields
            $operator->fill($data);
            $operator->save();

            // Sync tenants only if provided
            if (array_key_exists('tenant_ids', $data)) {
                $operator->companies()->sync($data['tenant_ids']);
            }
        });

        AuditLogger::log('update', 'operator_user', $operator->id, [
            'before' => $before,
            'after'  => $operator->fresh(),
        ]);

        //return response()->json(['data' => $operator]);
        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Operator user updated successfully',
            'data' => $operator->fresh(),
        ]);
    }

    /**
     * Assign role to operator
     */
    public function assignRole(Request $request, int $id)
    {
        $operator = Operator::findOrFail($id);
        $data = $request->validate([
            'operator_role_id' => 'required|exists:operator_roles,id',
        ]);
        $before = $operator->operator_role_id;
        $operator->update([
            'operator_role_id' => $data['operator_role_id'],
        ]);

        AuditLogger::log('role_changed', 'operator_user', $operator->id, [
            'before' => $before,
            'after'  => $data['operator_role_id'],
        ]);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Role updated successfully',
            'data' => $operator
        ]);
    }

    /**
     * Enable / Disable operator
     */
    public function toggleStatus(int $id)
    {
        $operator = Operator::findOrFail($id);
        $before = $operator->enabled;
        $operator->update([
            'enabled' => ! $operator->enabled,
        ]);

        AuditLogger::log('status_changed', 'operator_user', $operator->id, [
            'before' => $before,
            'after'  => $operator->enabled,
        ]);

        return response()->json([
            'status' => true,
            'success' => true,
            'error' => false,
            'message' => 'Operator status updated successfully',
            'data' => $operator
        ]);
    }
}
