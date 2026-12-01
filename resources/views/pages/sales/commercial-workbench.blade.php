@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            :pageTitle="$title ?? 'Commercial CRM & Costing Workbench'"
            category="Sales & Commercial"
        />

        <livewire:sales.commercial-crm-workbench :initialTab="$initialTab ?? 'INQUIRIES'" />
    </div>
@endsection
