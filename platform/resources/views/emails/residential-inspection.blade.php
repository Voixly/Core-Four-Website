@extends('emails.layout')

@section('content')
    <p style="margin:0 0 8px;font-size:13px;font-weight:700;letter-spacing:0.08em;text-transform:uppercase;color:#269B48">Free roof inspection</p>
    <p style="margin:0 0 17px;color:#0f2418">Hi {{ $firstName }},</p>
    {!! $bodyHtml !!}
    <p style="margin:20px 0 0;color:#0f2418">{{ $repName }}<br>Core Four Roofing</p>
@endsection
