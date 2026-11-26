@extends('adminlte::page')

@section('plugins.Sweetalert2', true)

@section('title', 'Email Campaigns')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-0">
                <i class="fas fa-envelope text-primary mr-2"></i>
                Email Campaigns
            </h1>
            <small class="text-muted">
                Create and manage promotional email campaigns
            </small>
        </div>

        <a href="{{ route('marketing.campaigns.create') }}" class="btn btn-primary mt-2 mt-md-0">
            <i class="fas fa-plus mr-1"></i>
            New Campaign
        </a>
    </div>
@endsection

@section('content')

    {{-- SUCCESS MESSAGE --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- CAMPAIGNS TABLE --}}
    <div class="card">

        <div class="card-header border-0">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-paper-plane text-primary mr-1"></i>
                Campaign Records
            </h3>
        </div>

        <div class="card-body p-0">

            @if ($campaigns->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>
                            <tr>
                                <th>Campaign</th>
                                <th>Subject</th>
                                <th>Status</th>
                                <th>Recipients</th>
                                <th>Created</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach ($campaigns as $campaign)
                                <tr>
                                    <td class="align-middle">
                                        <strong>{{ $campaign->name }}</strong>
                                    </td>

                                    <td class="align-middle">
                                        {{ $campaign->subject }}
                                    </td>

                                    <td class="align-middle">
                                        @php
                                            $statusClasses = [
                                                'draft' => 'secondary',
                                                'scheduled' => 'info',
                                                'sending' => 'warning',
                                                'sent' => 'success',
                                                'cancelled' => 'danger',
                                            ];
                                        @endphp

                                        <span class="badge badge-{{ $statusClasses[$campaign->status] ?? 'secondary' }}">
                                            {{ ucfirst($campaign->status) }}
                                        </span>
                                    </td>

                                    <td class="align-middle">
                                        {{ $campaign->recipients_count }}
                                    </td>

                                    <td class="align-middle">
                                        {{ $campaign->created_at->format('M d, Y') }}
                                    </td>

                                    {{-- VIEW CAMPAIGN --}}

                                    <td class="text-center align-middle">

                                        <a href="{{ route('marketing.campaigns.show', $campaign) }}"
                                            class="btn btn-info btn-sm" title="View campaign">

                                            <i class="fas fa-eye"></i>

                                        </a>


                                        @if ($campaign->status === 'draft')
                                            <a href="{{ route('marketing.campaigns.edit', $campaign) }}"
                                                class="btn btn-warning btn-sm" title="Edit campaign">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            @if (!auth()->user()->is_shift_nurse)
                                                <form action="{{ route('marketing.campaigns.destroy', $campaign) }}"
                                                    method="POST" class="d-inline">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="btn btn-outline-danger btn-sm"
                                                        onclick="deleteCampaign(this.form, @js($campaign->name))"
                                                        title="Delete campaign">

                                                        <i class="fas fa-trash-alt mr-1"></i>
                                                    </button>

                                                </form>
                                            @endif
                                        @endif
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>
            @else
                <div class="text-center py-5">

                    <i class="fas fa-envelope-open-text fa-3x text-muted mb-3"></i>

                    <h5>No campaigns created yet</h5>

                    <p class="text-muted">
                        Start by creating your first promotional email campaign.
                    </p>

                    <a href="{{ route('marketing.campaigns.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Create First Campaign
                    </a>

                </div>

            @endif

        </div>

        @if ($campaigns->hasPages())
            <div class="card-footer clearfix">
                {{ $campaigns->links() }}
            </div>
        @endif

    </div>

@endsection

@section('js')
    <script>
        function deleteCampaign(form, campaignName) {

            Swal.fire({
                title: 'Delete campaign?',
                html: `Are you sure you want to delete <strong>${campaignName}</strong>?`,
                type: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel'
            }).then(function(result) {

                console.log('SweetAlert result:', result);

                if (result.value || result.isConfirmed === true) {
                    console.log('Submitting campaign deletion...');
                    HTMLFormElement.prototype.submit.call(form);
                }

            });
        }
    </script>
@endsection
