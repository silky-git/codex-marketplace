<p class="mb-0">
    <span class="font-semibold spacing w-numbers">{{ trans('estimates::general.expiry_date') }}:</span>
    <span class="spacing {{app()->getLocale()=='ar-SA'?' float-left':' float-right '}}"><x-date date="{{ $expire_at }}" /></span>
</p>
