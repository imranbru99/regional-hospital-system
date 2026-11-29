@extends('layouts.app')
@section('title', 'Contact Oakspan')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Call (614) 555-1055, WhatsApp, or send a note — Columbus, OH crews are ready.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (614) 555-1055</p>
                <p><strong>Email:</strong> hello@oakspanhealth.example</p>
                <p><strong>Address:</strong> 700 Children\'s Drive, Suite 900, Columbus, OH 43205</p>
                <p><strong>Hours:</strong> Campus desks Mon–Fri 8am–6pm · Emergency 24/7 · Elective scheduling weekdays</p>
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
