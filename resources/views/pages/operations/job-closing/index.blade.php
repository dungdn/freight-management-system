@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Job Closing & Financial Reconciliation"
            category="Operations & Controlling"
        />

        <livewire:operations.job-closing-manager />
    </div>
@endsection
