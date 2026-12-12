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
                            <i class="bi bi-envelope me-2"></i> Send Email
                        </h4>
                        <div class="page-title-right">
                            <a href="{{ route('admin.sent-emails') }}" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-clock-history me-1"></i> Sent Emails Log
                            </a>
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
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Card -->
            <div class="row">
                <div class="col-xl-8 col-lg-10 mx-auto">
                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-pencil-square me-2 text-primary"></i> Compose Message
                            </h5>
                        </div>
                        <div class="card-body p-4">

                            <form action="{{ route('admin.send-email.post') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Recipient Email <span class="text-danger">*</span></label>
                                    <input type="email" name="to" value="{{ old('to') }}" required
                                           class="form-control @error('to') is-invalid @enderror"
                                           placeholder="recipient@example.com">
                                    @error('to')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Subject <span class="text-danger">*</span></label>
                                    <input type="text" name="subject" value="{{ old('subject') }}" required
                                           class="form-control @error('subject') is-invalid @enderror"
                                           placeholder="Email subject">
                                    @error('subject')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Message <span class="text-danger">*</span></label>
                                    <textarea name="message" rows="8" required
                                              class="form-control @error('message') is-invalid @enderror"
                                              placeholder="Write your message here...">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold">Attachment <span class="text-muted fw-normal">(optional)</span></label>
                                    <input type="file" name="attachment"
                                           class="form-control @error('attachment') is-invalid @enderror">
                                    <small class="text-muted">Maximum file size: 10 MB.</small>
                                    @error('attachment')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="text-end">
                                    <button type="submit" class="btn btn-primary px-5">
                                        <i class="bi bi-send me-2"></i> Send Email
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

@include('manager.footer')
