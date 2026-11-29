@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Carrier & Vendor Payables Matching"
            category="Accounting & Cost Control"
        />

        <livewire:accounting.carrier-payable-manager />
    </div>
@endsection
