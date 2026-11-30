@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Carrier Sailing Schedules & Voyage Tracking"
            category="Operations & Logistics"
        />

        <livewire:schedule.carrier-schedule-manager />
    </div>
@endsection
