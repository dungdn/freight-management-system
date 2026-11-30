@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Carrier Integrations & Telemetry Webhooks"
            category="Freight Operations"
        />

        <livewire:operations.carrier-integration-manager />
    </div>
@endsection
