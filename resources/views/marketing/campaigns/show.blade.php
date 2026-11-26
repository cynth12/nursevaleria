
@extends('adminlte::page')

@section('title', 'Campaign Details')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1>
                <i class="fas fa-envelope-open-text text-primary mr-2"></i>
                Campaign Details
            </h1>
            <small class="text-muted">Review your promotional email</small>
        </div>

        <a href="{{ route('marketing.campaigns.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Campaigns
        </a>
    </div>
@endsection

@section('content')

<div class="card card-primary card-outline">

    <div class="card-header">
        <h3 class="card-title font-weight-bold">
            {{ $campaign->name }}
        </h3>

        <div class="card-tools">
            <span class="badge badge-secondary">
                {{ ucfirst($campaign->status) }}
            </span>
        </div>
    </div>

    <div class="card-body">

        <div class="mb-4">
            <label class="text-muted">Campaign Name</label>
            <h5>{{ $campaign->name }}</h5>
        </div>

        <div class="mb-4">
            <label class="text-muted">Email Subject</label>
            <h4>{{ $campaign->subject }}</h4>
        </div>

        <hr>

        <div class="mb-3">
            <label class="text-muted">Email Content</label>

            <div class="border rounded p-4 bg-white"
                 style="min-height:250px; white-space:pre-wrap;">{{ $campaign->content }}</div>
        </div>

        <hr>

        <div class="row">
            <div class="col-md-4">
                <small class="text-muted">Created</small>
                <p>{{ $campaign->created_at->format('M d, Y h:i A') }}</p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Last Updated</small>
                <p>{{ $campaign->updated_at->format('M d, Y h:i A') }}</p>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Recipients</small>
                <p>{{ $campaign->recipients()->count() }}</p>
            </div>
        </div>

    </div>

    @if($campaign->status === 'draft')
        <div class="card-footer">
            <a href="{{ route('marketing.campaigns.edit', $campaign) }}"
               class="btn btn-warning">
                <i class="fas fa-edit mr-1"></i>
                Edit Campaign
            </a>
        </div>
    @endif

</div>

@endsection
