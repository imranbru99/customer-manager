@extends('layouts.app')

@section('title', 'Customercard')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Accra</p>
        <h1>Customercard</h1>
        <p>Customercard keeps a customer, how they pay, and the promise you still owe them.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Customers</a>
        </div>
        <ul><li><strong>Name</strong> — stored on each Customer Manager record.</li><li><strong>Pays by</strong> — stored on each Customer Manager record.</li><li><strong>Promise still open</strong> — stored on each Customer Manager record.</li><li><strong>Customer since</strong> — stored on each Customer Manager record.</li></ul>
    </div>
</section>
@endsection
