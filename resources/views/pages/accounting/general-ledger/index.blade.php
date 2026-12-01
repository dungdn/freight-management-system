@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="General Ledger & Chart of Accounts"
            category="Finance & Accounting"
        />

        <livewire:accounting.general-ledger-manager />
    </div>
@endsection
