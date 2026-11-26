
@extends('adminlte::page')

@section('title', 'Create Email Campaign')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-0">
                <i class="fas fa-envelope-open-text text-primary mr-2"></i>
                Create Campaign
            </h1>
            <small class="text-muted">
                Prepare a new promotional email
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
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">

        <div class="col-lg-8">

            <div class="card card-primary card-outline">

                <div class="card-header">
                    <h3 class="card-title font-weight-bold">
                        <i class="fas fa-pen mr-1"></i>
                        Campaign Information
                    </h3>
                </div>

                <form action="{{ route('marketing.campaigns.store') }}"
                      method="POST">

                    @csrf

                    <div class="card-body">

                        <div class="form-group">
                            <label for="name">Campaign Name</label>

                            <input type="text"
                                   name="name"
                                   id="name"
                                   class="form-control @error('name') is-invalid @enderror"
                                   placeholder="Example: Christmas Promotion 2026"
                                   value="{{ old('name') }}"
                                   maxlength="150"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="subject">Email Subject</label>

                            <input type="text"
                                   name="subject"
                                   id="subject"
                                   class="form-control @error('subject') is-invalid @enderror"
                                   placeholder="Example: Special offers for you!"
                                   value="{{ old('subject') }}"
                                   maxlength="255"
                                   required>

                            @error('subject')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="content">Email Content</label>

                            <textarea name="content"
                                      id="content"
                                      rows="12"
                                      class="form-control @error('content') is-invalid @enderror"
                                      placeholder="Write your promotional email here..."
                                      required>{{ old('content') }}</textarea>

                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            <small class="form-text text-muted">
                                You can prepare your promotional message here.
                            </small>
                        </div>

                    </div>

                    <div class="card-footer d-flex justify-content-between">

                        <a href="{{ route('marketing.campaigns.index') }}"
                           class="btn btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Save as Draft
                        </button>

                    </div>

                </form>

            </div>

        </div>

        <div class="col-lg-4">

            <div class="card card-info card-outline">

                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle mr-1"></i>
                        Campaign Guide
                    </h3>
                </div>

                <div class="card-body">

                    <p>
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Give your campaign a descriptive name.
                    </p>

                    <p>
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Write an attractive email subject.
                    </p>

                    <p>
                        <i class="fas fa-check-circle text-success mr-2"></i>
                        Prepare your promotional message.
                    </p>

                    <hr>

                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        Saving this campaign does not send any emails.
                        It will remain a draft until it is reviewed and
                        prepared for sending.
                    </div>

                </div>

            </div>

        </div>

    </div>

@endsection
