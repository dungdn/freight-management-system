@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Customer Self-Service Portal"
            category="Client Services"
        />

        <livewire:portal.customer-self-service-portal />
    </div>
@endsection
