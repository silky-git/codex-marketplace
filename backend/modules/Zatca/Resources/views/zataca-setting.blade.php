<x-layouts.admin>
    <x-slot name="title">{{ trans_choice('zatca::general.zatca-settings', 1) }}</x-slot>


    <x-slot name="buttons">
        @if (session('message'))
            <div id="toast-success"
                class="flex items-right w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg dark:bg-green-800 dark:text-green-200">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Check icon</span>
                </div>
                <div class="ml-3 text-sm font-normal">{{ session('message') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div id="toast-error"
                class="flex items-right w-full max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow dark:text-gray-400 dark:bg-gray-800"
                role="alert">
                <div
                    class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg dark:bg-red-800 dark:text-red-200">
                    <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10 2a8 8 0 018 8 8 8 0 01-8 8 8 8 0 01-8-8 8 8 0 018-8zm0 3a1 1 0 00-1 1v4a1 1 0 002 0V6a1 1 0 00-1-1zm0 8a1 1 0 100 2 1 1 0 000-2z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <span class="sr-only">Error icon</span>
                </div>
                <div class="ml-3 text-sm font-normal">{!! session('error') !!}</div>
            </div>
        @endif
    </x-slot>

    <x-slot name="content">
        <style>
            .disabled {
                pointer-events: none;
                opacity: 0.5;
                background-color: #f0f0f0;
                color: #ccc;
            }

            /* Error message styling */
            .error-message {
                position: absolute;
                top: 0;
                left: 0;
                width: 100%;
                z-index: 10;
                padding: 8px 16px;
                background-color: rgba(255, 99, 71, 0.9);
                /* A semi-transparent red */
                color: white;
                border-radius: 4px;
                text-align: center;
            }

            /* Error text styling */
            .error-text {
                color: red;
                font-size: 0.875rem;
                /* Adjust font size */
                margin-top: 5px;
            }

            /* Style for the select dropdown to make it look like the other input fields */
            select {
                width: 100%;
                padding: 10px;
                margin-top: 8px;
                font-size: 0.875rem;
                border-radius: 8px;
                border: 1px solid #ccc;
                background-color: #fff;
                color: #333;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                transition: all 0.2s ease-in-out;
            }

            select:focus {
                border-color: #4C51BF;
                outline: none;
                box-shadow: 0 0 0 2px rgba(76, 81, 191, 0.3);
            }

            /* Add some padding for better spacing between text and the dropdown */
            .form-group {
                margin-bottom: 16px;
            }

            .custom-select-style {
                width: 167px;
                margin-left: -131px;
                height: 48px;
                margin-top: 21px;
            }

            .label-spacing {
                margin-bottom: 10px;
                /* Adjust the space between label and select */
            }
        </style>

        <x-form.container>
            @if (!empty($pcsid_date) && $pcsid_date->isPast())
                <div class="flex items-start gap-3 bg-yellow-100 p-4 rounded-xl mb-4">
                    <svg class="w-6 h-6 text-yellow-600 mt-1" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.054 0 1.918-.816 1.994-1.85L21 17V7a2 2 0 00-1.85-1.995L19 5H5a2 2 0 00-1.995 1.85L3 7v10a2 2 0 001.85 1.995L5 19z" />
                    </svg>
                    <div>
                        <p class="font-semibold">Production CSID Expiry Alert</p>
                        <p class="text-sm">
                            Your production CSID has expired
                            <span class="font-medium text-red-600">{{ $pcsid_date->format('Y-m-d') }}</span>.
                            Just generate the new OTP code from the
                            <a href="https://fatoora.zatca.gov.sa/" target="_blank"
                                class="text-blue-700 underline font-medium hover:text-blue-900">
                                Fatoora ZATCA website
                            </a>, fill in the information, and submit the form.
                        </p>
                    </div>
                </div>
            @endif



            <x-form id="zatca-setting" route="zatca.on-boarding.store">
                <x-form.section>
                    <x-slot name="head">
                        <x-form.section.head title="{{ trans('zatca::general.form_description') }}" />
                    </x-slot>

                    <x-slot name="body">
                        <x-form.group.text name="organizationName"
                            label="{{ trans('zatca::general.organizationName') }}"
                            value="{{ $setting->organizationName ?? null }}" />
                        @error('organizationName')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="commonName" label="{{ trans('zatca::general.commonName') }}"
                            value="{{ $setting->commonName ?? null }}" />
                        @error('commonName')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="organizationalUnitName"
                            label="{{ trans('zatca::general.organizationalUnitName') }}"
                            value="{{ $setting->organizationalUnitName ?? null }}" />
                        @error('organizationalUnitName')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="emailAddress" label="{{ trans('zatca::general.emailAddress') }}"
                            value="{{ $setting->emailAddress ?? null }}" />
                        @error('emailAddress')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="taxNumber" label="{{ trans('zatca::general.taxNumber') }}"
                            value="{{ $setting->taxNumber ?? null }}" />
                        @error('taxNumber')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="otp" label="{{ trans('zatca::general.otp') }}"
                            value="{{ $setting->otp ?? null }}" />
                        @error('otp')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <style>

                        </style>

                        <label for="business_type" class="block text-sm font-medium text-gray-700 mb-2 label-spacing">
                            Business Type
                        </label>

                        <select name="business_type" id="business_type"
                            class="custom-select-style w-full text-sm px-3 py-2.5 mt-3 rounded-lg border border-light-gray text-black placeholder-light-gray bg-white disabled:bg-gray-200 focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 {{ !empty($setting->business_type) ? 'disabled' : '' }}">
                            <option value="" disabled selected>Select Business Type</option>
                            @foreach ($business_type as $key => $value)
                                <option value="{{ $key }}"
                                    {{ old('business_type', $setting->business_type ?? "") == $key ? 'selected' : '' }}>
                                    {{ $value }}
                                </option>
                            @endforeach
                        </select>


                        @error('business_type')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="businessCategory"
                            label="{{ trans('zatca::general.businessCategory') }}"
                            value="{{ $setting->businessCategory ?? null }}" />
                        @error('businessCategory')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="registeredAddress"
                            label="{{ trans('zatca::general.registeredAddress') }}"
                            value="{{ $setting->registeredAddress ?? null }}" />
                        @error('registeredAddress')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="street_name" label="{{ trans('zatca::general.street_name') }}"
                            value="{{ $setting->street_name ?? null }}" />
                        @error('street_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="building_number" label="{{ trans('zatca::general.building_number') }}"
                            value="{{ $setting->building_number ?? null }}" />
                        @error('building_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="postal_number" label="{{ trans('zatca::general.postal_number') }}"
                            value="{{ $setting->postal_number ?? null }}" />
                        @error('postal_number')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="city" label="{{ trans('zatca::general.city') }}"
                            value="{{ $setting->city ?? null }}" />
                        @error('city')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="city_sub_division"
                            label="{{ trans('zatca::general.city_sub_division') }}"
                            value="{{ $setting->city_sub_division ?? null }}" />
                        @error('city_sub_division')
                            <div class="error-message">{{ $message }}</div>
                        @enderror

                        <x-form.group.text name="plot_identification"
                            label="{{ trans('zatca::general.plot_identification') }}"
                            value="{{ $setting->plot_identification ?? null }}" />
                        @error('plot_identification')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </x-slot>
                </x-form.section>

                <x-form.section>
                    <x-slot name="foot">
                        <button type="submit"
                            class="text-white bg-schemePrimary-blue hover:bg-schemeTertiary-blue focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-md text-sm px-5 py-2.5 text-center inline-flex items-center mr-2 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
                            Save and Update
                        </button>
                    </x-slot>
                </x-form.section>
            </x-form>
        </x-form.container>

        @if (isset($keys))
            <div>
                <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
                    <h3>Company Keys</h3>
                    <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                        <tbody>

                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    ZATCA Environment
                                </th>
                                <td class="px-6 py-4">
                                    {{ env('ZATCA_ENVIRONMENT') }}
                                </td>
                            </tr>

                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    CNF
                                </th>
                                <td class="px-6 py-4">
                                    {{ $keys->cnf }}
                                </td>
                            </tr>

                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    public_key
                                </th>
                                <td class="px-6 py-4">
                                    {{ $keys->public_key }}
                                </td>
                            </tr>

                            <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                <th scope="row"
                                    class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                    csr
                                </th>
                                <td class="px-6 py-4">
                                    {{ $keys->csr }}
                                </td>
                            </tr>

                            @if (!empty($keys->secret_production))
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <th scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        Production CSID
                                    </th>
                                    <td class="px-6 py-4">
                                        {{ $keys->secret_production }}
                                    </td>
                                </tr>
                            @else
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                                    <th scope="row"
                                        class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                                        Production CSID Generated
                                    </th>
                                    <td class="px-6 py-4 {{ empty($keys->secret_production) ? 'bg-themeColors-red' : '' }}"
                                        style="color: white;font-size:10px">
                                        {{ empty($keys->secret_production) ? 'No' : '' }}
                                    </td>
                                </tr>
                            @endif

                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </x-slot>
</x-layouts.admin>
