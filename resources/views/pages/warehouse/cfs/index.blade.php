@extends('layouts.app')

@section('content')
    <div class="space-y-6">
        <x-common.page-breadcrumb
            pageTitle="CFS Warehouse & Container Stuffing Management"
            category="Warehouse & CFS"
        />

        <livewire:warehouse.cfs-warehouse-manager />
    </div>
@endsection
