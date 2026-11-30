@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Operations & Executive BI Analytics"
            category="Analytics & Intelligence"
        />

        <livewire:analytics.freight-analytics-dashboard />
    </div>
@endsection
