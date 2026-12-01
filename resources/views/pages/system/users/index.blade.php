@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="Users, RBAC Permissions, Approvals & Audit Trail"
            category="System & Governance"
        />

        <livewire:system.enterprise-governance-manager />
    </div>
@endsection
