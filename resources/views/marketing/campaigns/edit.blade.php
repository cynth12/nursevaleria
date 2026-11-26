
@extends('adminlte::page')

@section('title', 'Edit Email Campaign')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">
                <i class="fas fa-edit text-warning mr-2"></i>
                Edit Campaign
            </h1>
            <small class="text-muted">
                Modify your promotional email campaign
            </small>
        </div>

        <a href="{{ route('marketing.campaigns.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Back to Campaigns
        </a>
    </div>
@endsection

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-warning card-outline">

        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                Campaign Information
            </h3>
        </div>

        <form action="{{ route('marketing.campaigns.update', $campaign) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="form-group">
                    <label for="name">Campaign Name</label>
                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control"
                           value="{{ old('name', $campaign->name) }}"
                           maxlength="150"
                           required>
                </div>

                <div class="form-group">
                    <label for="subject">Email Subject</label>
                    <input type="text"
                           name="subject"
                           id="subject"
                           class="form-control"
                           value="{{ old('subject', $campaign->subject) }}"
                           maxlength="255"
                           required>
                </div>

                <div class="form-group">
                    <label for="content">Email Content</label>
                    <textarea name="content"
                              id="content"
                              rows="12"
                              class="form-control"
                              required>{{ old('content', $campaign->content) }}</textarea>
                </div>

            </div>

            <div class="card-footer d-flex justify-content-between">

                <a href="{{ route('marketing.campaigns.index') }}"
                   class="btn btn-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i>
                    Update Campaign
                </button>

            </div>

        </form>

    </div>

@endsection
