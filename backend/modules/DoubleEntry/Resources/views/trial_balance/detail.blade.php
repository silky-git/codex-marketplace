@push('css')
    <style>
        .w-1\/12 {
            width: 14% !important;
        }

        .mb-8 {
            margin-bottom: 0rem;
        }

        .cornsilk {
            background-color: #FAF9F6 !important;
        }

        .font-bold {
            font-weight: 700;
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem;
        }
    </style>
@endpush()

@include($class->views['detail.content.header'])

<tbody>
    @if (!$class->no_records)
        @foreach ($class->tables as $table_key => $table_name)
            @include($class->views['detail.table'])
        @endforeach
    @else
        <div class="table-responsive my-8">
            {{ trans('general.no_records') }}
        </div>
    @endif

</tbody>

@include($class->views['detail.content.footer'])
