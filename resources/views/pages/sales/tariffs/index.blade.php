@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Freight Rate Tariffs & Auto-Rating Matrix"
            category="Sales & Commercial"
        />

        <livewire:tariff.freight-tariff-manager />
    </div>
@endsection
