@include('manager.header')
@include('manager.navbar')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <!-- Page Title -->
            <div class="row mb-4">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18 fw-bold">
                            <i class="bi bi-clock-history me-2"></i> Sent Emails
                        </h4>
                        <div class="page-title-right d-flex gap-2">
                            <a href="{{ route('admin.send-email') }}" class="btn btn-sm btn-primary">
                                <i class="bi bi-plus-lg me-1"></i> Compose New
                            </a>
                            @if($emails->total() > 0)
                            <form action="{{ route('admin.sent-emails.clear') }}" method="POST"
                                  onsubmit="return confirm('Delete ALL sent email records? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">
                                    <i class="bi bi-trash3 me-1"></i> Clear All
                                </button>
                            </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Alerts -->
            @if(session('status'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('status') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Table Card -->
            <div class="card shadow-sm border-0">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>To</th>
                                    <th>Subject</th>
                                    <th>Message Preview</th>
                                    <th>Sent At</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($emails as $email)
                                <tr>
                                    <td>{{ $loop->iteration + ($emails->currentPage() - 1) * $emails->perPage() }}</td>
                                    <td>{{ $email->to }}</td>
                                    <td>{{ $email->subject }}</td>
                                    <td>{{ Str::limit($email->message, 60) }}</td>
                                    <td>{{ $email->created_at->format('d M Y, H:i') }}</td>
                                    <td class="text-end">
                                        <form action="{{ route('admin.sent-emails.destroy', $email) }}" method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this email record?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">No emails have been sent yet.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if($emails->hasPages())
                <div class="card-footer bg-white border-top">
                    {{ $emails->links() }}
                </div>
                @endif
            </div>

        </div>
    </div>
</div>

@include('manager.footer')
