@extends('layouts.app')
@section('title', 'Contact Northgrove')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (612) 555-0913, WhatsApp, or send a note — Minneapolis, MN crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (612) 555-0913</p>
                <p><strong>Email:</strong> hello@northgrovevet.example</p>
                <p><strong>Address:</strong> 2200 Hennepin Avenue, Suite 100, Minneapolis, MN 55405</p>
                <p><strong>Hours:</strong> Mon–Fri 7am–8pm · Sat 8am–4pm · Emergency triage on call across locations</p>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label>Name</label>
                    <input name="name" value="{{ old('name') }}" required>
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div>
                    <label>Phone</label>
                    <input name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label>Subject</label>
                    <input name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label>Message</label>
                    <textarea name="message" rows="5" required>{{ old('message') }}</textarea>
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection
