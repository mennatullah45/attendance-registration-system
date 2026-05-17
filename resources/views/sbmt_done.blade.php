@extends('mainlayout')

@section('content')
<div class="container">
    <h1>Submission Completed</h1>
    <p>Your submission has been processed successfully.</p>
    <a href="{{ url('/') }}" class="btn">Go Back Home</a>
</div>
@endsection