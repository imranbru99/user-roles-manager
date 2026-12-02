@extends('layouts.app')

@section('title', 'Rolesdesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Rolesdesk</h1>
        <p>Rolesdesk grants a role to a person and records who granted it.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Roles</a>
        </div>
        <ul><li><strong>Person</strong> — stored on each User Roles Manager record.</li><li><strong>Role</strong> — stored on each User Roles Manager record.</li><li><strong>Granted by</strong> — stored on each User Roles Manager record.</li><li><strong>Date</strong> — stored on each User Roles Manager record.</li></ul>
    </div>
</section>
@endsection
