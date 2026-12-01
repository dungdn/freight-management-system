@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Financial Statements, VAT Tax & Bank Reconciliation"
            category="Finance & Accounting"
        />

        <livewire:accounting.financial-statements-manager />
    </div>
@endsection
