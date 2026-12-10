<?php

namespace App\Http\Requests\Auth;

use App\Rules\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class User extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {

        $picture = 'nullable';

        if ($this->files->get('picture')) {
            $picture = 'mimes:' . config('filesystems.mimes')
                . '|between:0,' . config('filesystems.max_size') * 1024
                . '|dimensions:max_width=' . config('filesystems.max_width') . ',max_height=' . config('filesystems.max_height');
        }

        $email = 'required|email';

        $warehouses = ['required', 'array', 'exists:inventory_warehouses,id'];

        if (in_array($this->getMethod(), ['PATCH', "PUT"])) {
            // Updating user
            $id = is_numeric($this->user) ? $this->user : $this->user->getAttribute('id');
            $companies = $this->user->can('read-common-companies') ? 'required' : '';
            // $roles = $this->user->can('read-auth-roles') ? 'required|string' : '';
            $roles = (user()->hasRole('admin') || user()->hasRole('manager')) && user()->id !== $id
            ? 'required|string'
            : 'nullable';

            if ($this->user->contact) {
                $email .= '|unique:contacts,NULL,'
                    . $this->user->contact->id . ',id'
                    . ',company_id,' . company_id()
                    . ',type,customer'
                    . ',deleted_at,NULL';
            }

            if ($this->user->id == user_id()) {
                $warehouses[0] = 'nullable';
            }
        } else {
            // Creating user
            $id = null;
            $companies = 'required';
            $roles = (user()->hasRole('admin') || user()->hasRole('manager')) ? 'required|string' : 'nullable';
        }

        if (request()->is(company_id() . "/api/*")) {
            $companies = "nullable";
            $roles = "nullable";
        }

        $email .= '|unique:users,email,' . $id . ',id,deleted_at,NULL';

        $change_password = $this->request->get('change_password') == true || $this->request->get('change_password') != null;

        $current_password = $change_password ? '|current_password' : '';
        $password = $change_password ? 'confirmed' : '';

        return [
            'name'              => 'required|string',
            'email'             => $email,
            'current_password'  => 'required_if:change_password,true' . $current_password,
            'password'          => ['required_if:change_password,true', new StrongPassword, $password],
            'companies'         => $companies,
            'roles'             => $roles,
            'picture'           => $picture,
            'warehouses'        => $warehouses,
            'username' => [
                'nullable',
                'string',
                'unique:users,username,' . $id . ',id,deleted_at,NULL',
                'regex:/^[a-zA-Z0-9]+$/',
                'min:6',
                'max:28',
                // :TODO need to recheck
                // function ($attribute, $value, $fail) {
                //     $user = $this->route('user');
                //     if ($user && $user->exists && $this->request->has('username')  && auth()->user()->username !== $value && auth()->user()->username !== null) {
                //         $fail(trans('validation.custom.username_can_not_change'));
                //     }
                // },

            ],
        ];
    }

    public function messages()
    {
        $picture_dimensions = trans('validation.custom.invalid_dimension', [
            'attribute'     => Str::lower(trans_choice('general.pictures', 1)),
            'width'         => config('filesystems.max_width'),
            'height'        => config('filesystems.max_height'),
        ]);

        return [
            'picture.dimensions' => $picture_dimensions,
        ];
    }
}
