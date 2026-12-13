{{-- پیام‌های فلش به صورت توست --}}
@if(session('status'))
    <div data-toast="success" data-text="{{ session('status') }}"></div>
@endif
@if(session('error'))
    <div data-toast="error" data-text="{{ session('error') }}"></div>
@endif
@if($errors->any())
    @foreach($errors->all() as $e)
        <div data-toast="error" data-text="{{ $e }}"></div>
    @endforeach
@endif
