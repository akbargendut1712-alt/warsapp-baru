@extends('v_layouts.app')
@section('content')

<!-- Google Maps embed (WARSO Bogor Cihideung) -->
<div class="container" style="max-width:1200px;margin-top:20px;margin-bottom:40px;">
    <iframe
        src="https://www.google.com/maps?q=Warso%20Bogor%20Cihideung&output=embed"
        width="100%"
        height="600"
        style="border:0;border-radius:12px;box-shadow:0 18px 40px rgba(80,50,30,0.08);"
        allowfullscreen=""
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</div>

@endsection
