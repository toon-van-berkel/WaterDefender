@extends('layouts.app')

@section('content')
    <section class="section information-page container" aria-labelledby="information-title">
        <h1 id="information-title">{{ $title }}</h1>

        @if ($title === 'Privacy Policy')
            <p>WaterDefender is an educational demonstration website developed by students as part of a Creative Media and Game Technologies project at Rotterdam University of Applied Sciences.</p>
            <p>This platform is intended for educational and demonstration purposes. Please do not enter sensitive personal or financial information. Information submitted through the platform may be processed and stored for development and testing purposes.</p>
        @elseif ($title === 'Donation Terms')
            <p>WaterDefender is an educational demonstration website and does not represent an operational charity or fundraising organization.</p>
            <p>The donation functionality is intended to demonstrate how a digital donation platform could work. Demonstration donations do not constitute charitable contributions and are not intended to fund real-world environmental projects.</p>
            <p>Do not submit real payments or financial information through this demonstration.</p>
        @endif
    </section>
@endsection
