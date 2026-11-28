@php
    $flashMessage = session('success') ?? session('message') ?? (session('status') === 'verification-link-sent' ? 'Tautan verifikasi baru telah dikirim ke email kamu.' : null);
@endphp

<div id="sweet-alert-flash" data-message="{{ $flashMessage }}" hidden></div>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
<script src="{{ asset('js/sweet-alert.js') }}"></script>
