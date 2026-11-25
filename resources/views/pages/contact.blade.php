@extends('layouts.app')
@section('title', 'Contact Ledgerline Estimating')
@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Contact</h2>
            <p class="lede">Share your plan set, bid date, and CSI divisions needed. We’ll confirm scope, turnaround, and delivery format for Metro Atlanta work.</p>
            <div class="panel">
                <p><strong>Phone:</strong> (404) 555-0187</p>
                <p><strong>Email:</strong> hello@ledgerlineest.com</p>
                <p><strong>Estimator desk:</strong> estimator@ledgerlineest.com</p>
                <p><strong>Service area:</strong> Atlanta, Marietta, Decatur, Sandy Springs & Metro Atlanta</p>
                <p><strong>WhatsApp:</strong> <a href="https://wa.me/14045550187" target="_blank" rel="noopener">Chat now</a></p>
            </div>
        </div>
        <div class="panel">
            @if(session('success'))
                <div class="flash">{{ session('success') }}</div>
            @endif
            <form class="stack" method="post" action="{{ route('contact.store') }}">
                @csrf
                <div>
                    <label for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
                    @error('email')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <div>
                    <label for="phone">Phone</label>
                    <input id="phone" name="phone" value="{{ old('phone') }}">
                </div>
                <div>
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" value="{{ old('subject') }}">
                </div>
                <div>
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                    @error('message')<small style="color:#b91c1c">{{ $message }}</small>@enderror
                </div>
                <button class="btn btn-primary" type="submit">Send message</button>
            </form>
        </div>
    </div>
</section>
@endsection