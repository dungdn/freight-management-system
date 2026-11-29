@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Receipts & Bank Payments"
            category="Accounting & Treasury"
        />

        <livewire:accounting.payment-receipt-manager />
    </div>
@endsection
