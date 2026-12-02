@extends('layouts.app')

@section('title', 'Kpiline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Kampala</p>
        <h1>Kpiline</h1>
        <p>Kpiline tracks a KPI name, the target, the actual, and the week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">KPIs</a>
        </div>
        <ul><li><strong>KPI</strong> — stored on each KPI Tracker record.</li><li><strong>Week</strong> — stored on each KPI Tracker record.</li><li><strong>Target</strong> — stored on each KPI Tracker record.</li><li><strong>Actual</strong> — stored on each KPI Tracker record.</li></ul>
    </div>
</section>
@endsection
