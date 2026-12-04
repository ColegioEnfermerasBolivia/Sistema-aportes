<div
    id="flash-alerts"
    hidden
    data-success="{{ session('success') }}"
    data-error="{{ session('error') }}"
    data-warning="{{ session('warning') }}"
    data-validation-errors="{{ \Illuminate\Support\Js::encode($errors->all()) }}">
</div>