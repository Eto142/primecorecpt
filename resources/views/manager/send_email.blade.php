@include('manager.header')
@include('manager.navbar')

{{-- Quill rich-text editor styles --}}
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">

<style>
    /* ── Editor shell ─────────────────────────────────────── */
    #editor-container {
        min-height: 220px;
        border-radius: 0 0 .375rem .375rem;
        font-size: 15px;
        line-height: 1.75;
        background: #fff;
    }
    .ql-toolbar.ql-snow {
        border-radius: .375rem .375rem 0 0;
        border-color: #dee2e6;
        background: #f8f9fa;
    }
    .ql-container.ql-snow {
        border-color: #dee2e6;
        border-top: none;
    }
    /* make toolbar icons look consistent */
    .ql-toolbar.ql-snow .ql-formats {
        margin-right: 10px;
    }

    /* ── Character / word counter ─────────────────────────── */
    #editor-meta {
        font-size: 12px;
        color: #6c757d;
        text-align: right;
        margin-top: 4px;
    }

    /* ── Live email preview panel ─────────────────────────── */
    #preview-panel {
        display: none;
        margin-top: 24px;
    }
    #preview-frame {
        width: 100%;
        min-height: 480px;
        border: 1px solid #dee2e6;
        border-radius: .5rem;
        background: #f3f7ff;
    }

    /* ── Send button loading state ────────────────────────── */
    #send-btn[disabled] .spinner-border { display: inline-block !important; }
</style>

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            {{-- ── Page Title ─────────────────────────────────────── --}}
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

            {{-- ── Alerts ──────────────────────────────────────────── --}}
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

            {{-- ── Compose card ────────────────────────────────────── --}}
            <div class="row">
                <div class="col-xl-8 col-lg-10 mx-auto">
                    <div class="card shadow-sm border-0">

                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-semibold">
                                <i class="bi bi-pencil-square me-2 text-primary"></i> Compose Message
                            </h5>
                        </div>

                        <div class="card-body p-4">
                            <form id="email-form"
                                  action="{{ route('admin.send-email.post') }}"
                                  method="POST"
                                  enctype="multipart/form-data">
                                @csrf

                                {{-- To ------------------------------------------------ --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Recipient Email <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-person-fill text-secondary"></i>
                                        </span>
                                        <input type="email" name="to" value="{{ old('to', $to ?? '') }}" required
                                               class="form-control @error('to') is-invalid @enderror"
                                               placeholder="recipient@example.com">
                                    </div>
                                    @error('to')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Subject ------------------------------------------ --}}
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        Subject <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light">
                                            <i class="bi bi-chat-left-text text-secondary"></i>
                                        </span>
                                        <input type="text" name="subject" id="subject-input"
                                               value="{{ old('subject') }}" required
                                               class="form-control @error('subject') is-invalid @enderror"
                                               placeholder="Email subject">
                                    </div>
                                    @error('subject')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Rich-text message --------------------------------- --}}
                                <div class="mb-1">
                                    <label class="form-label fw-semibold">
                                        Message <span class="text-danger">*</span>
                                    </label>

                                    {{-- Quill toolbar + editor --}}
                                    <div id="editor-container">{{ old('message') }}</div>

                                    {{-- Hidden field submitted with the form (no 'required' – JS validates) --}}
                                    <textarea name="message" id="message-hidden"
                                              class="d-none @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                                    @error('message')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- word / char counter --}}
                                <div id="editor-meta">
                                    <span id="word-count">0</span> words &nbsp;|&nbsp;
                                    <span id="char-count">0</span> chars
                                </div>

                                {{-- Live preview toggle --}}
                                <div class="mb-4 mt-3">
                                    <button type="button" id="toggle-preview"
                                            class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i> Preview Email
                                    </button>
                                    <small class="text-muted ms-2">See how it looks before sending.</small>
                                </div>

                                {{-- Preview panel --}}
                                <div id="preview-panel">
                                    <label class="form-label fw-semibold text-muted small text-uppercase letter-spacing-1">
                                        <i class="bi bi-eye me-1"></i> Live Preview
                                    </label>
                                    <iframe id="preview-frame" frameborder="0" scrolling="auto"></iframe>
                                </div>

                                {{-- Attachment --------------------------------------- --}}
                                <div class="mb-4">
                                    <label class="form-label fw-semibold">
                                        Attachment
                                        <span class="text-muted fw-normal">(optional)</span>
                                    </label>
                                    <input type="file" name="attachment"
                                           class="form-control @error('attachment') is-invalid @enderror">
                                    <small class="text-muted">Maximum file size: 10 MB.</small>
                                    @error('attachment')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Submit ------------------------------------------ --}}
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">
                                        <i class="bi bi-shield-lock me-1"></i>
                                        Sent via PrimeCore Capitals secure mail
                                    </small>
                                    <button type="submit" id="send-btn" class="btn btn-primary px-5">
                                        <span class="spinner-border spinner-border-sm me-2 d-none"
                                              role="status" aria-hidden="true"></span>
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

{{-- ── Quill JS ──────────────────────────────────────────────────── --}}
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── 1. Initialise Quill ──────────────────────────────────────────
    const quill = new Quill('#editor-container', {
        theme: 'snow',
        placeholder: 'Write your message here…',
        modules: {
            toolbar: [
                [{ header: [false, 1, 2, 3] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ color: [] }, { background: [] }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                [{ indent: '-1' }, { indent: '+1' }],
                ['link'],
                ['clean']
            ]
        }
    });

    // Pre-fill if old() value exists (after validation failure)
    const hidden = document.getElementById('message-hidden');
    if (hidden.value.trim() !== '') {
        quill.clipboard.dangerouslyPasteHTML(hidden.value);
    }

    // ── 2. Word / char counter ───────────────────────────────────────
    function updateCounts () {
        const text  = quill.getText().trim();
        const words = text === '' ? 0 : text.split(/\s+/).filter(Boolean).length;
        document.getElementById('word-count').textContent = words;
        document.getElementById('char-count').textContent = text.length;
    }
    quill.on('text-change', updateCounts);
    updateCounts();

    // ── 3. Sync Quill HTML → hidden textarea before submit ───────────
    document.getElementById('email-form').addEventListener('submit', function (e) {
        const html = quill.root.innerHTML;

        // Quill always leaves at least <p><br></p> when empty
        const isEmpty = html === '<p><br></p>' || quill.getText().trim() === '';

        if (isEmpty) {
            e.preventDefault();
            quill.root.style.outline = '2px solid #dc3545';
            quill.root.focus();
            return;
        }

        // Clear any previous error outline
        quill.root.style.outline = '';

        // Populate hidden textarea so the form posts the HTML
        hidden.value = html;

        // Disable button AFTER the submit is committed (prevents double-send)
        const btn = document.getElementById('send-btn');
        setTimeout(function () {
            btn.disabled = true;
            btn.querySelector('.spinner-border').classList.remove('d-none');
        }, 0);
    });

    // ── 4. Live email preview ────────────────────────────────────────
    const previewPanel  = document.getElementById('preview-panel');
    const previewFrame  = document.getElementById('preview-frame');
    const toggleBtn     = document.getElementById('toggle-preview');
    const subjectInput  = document.getElementById('subject-input');
    let   previewOpen   = false;

    function buildPreviewHtml () {
        const subject = subjectInput.value || '(no subject)';
        const body    = quill.root.innerHTML;

        // Inline the brand colours so the iframe is self-contained
        return `<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body{margin:0;padding:24px;background:#f3f7ff;font-family:Arial,sans-serif;}
  .card{max-width:580px;margin:0 auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 24px rgba(54,83,167,.12);}
  .stripe{height:5px;background:#ff782d;}
  .hdr{background:#3653a7;padding:24px 32px 20px;text-align:center;}
  .hdr img{height:40px;}
  .hdr p{margin:8px 0 0;font-size:11px;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.6);}
  .subj{background:#252831;padding:14px 32px;}
  .subj p{margin:0;font-size:17px;font-weight:700;color:#fff;}
  .body{padding:32px 36px 24px;}
  .body .greeting{font-size:15px;color:#252831;margin:0 0 16px;}
  .rule{height:3px;width:48px;background:#ff782d;border-radius:2px;margin-bottom:20px;}
  .content{font-size:15px;line-height:1.8;color:#3a3a3a;margin-bottom:28px;}
  /* preserve Quill formatting */
  .content strong,.content b{font-weight:700;}
  .content em,.content i{font-style:italic;}
  .content u{text-decoration:underline;}
  .content s{text-decoration:line-through;}
  .content h1{font-size:1.4em;margin:.6em 0;}
  .content h2{font-size:1.25em;margin:.5em 0;}
  .content h3{font-size:1.1em;margin:.4em 0;}
  .content ul,.content ol{padding-left:1.4em;margin:.4em 0;}
  .content a{color:#ff782d;}
  .help{background:#f3f7ff;border-left:4px solid #3653a7;border-radius:8px;padding:14px 18px;margin-bottom:28px;}
  .help .label{font-size:12px;color:#3653a7;font-weight:700;text-transform:uppercase;letter-spacing:.8px;margin:0 0 4px;}
  .help p{margin:0;font-size:13px;color:#555;}
  .help a{color:#ff782d;font-weight:600;text-decoration:none;}
  .sig{border-top:1px solid #e9e9ea;padding-top:20px;}
  .sig .from{margin:0 0 2px;font-size:14px;color:#666;}
  .sig .name{margin:0;font-size:15px;font-weight:700;color:#3653a7;}
  .footer{background:#252831;padding:20px 32px;text-align:center;}
  .footer p{margin:0 0 8px;font-size:12px;color:rgba(255,255,255,.5);line-height:1.6;}
  .footer .brand{font-size:12px;font-weight:700;color:#ff782d;letter-spacing:1px;text-transform:uppercase;margin:0 0 4px;}
  .footer .copy{font-size:11px;color:rgba(255,255,255,.3);}
</style>
</head>
<body>
<div class="card">
  <div class="stripe"></div>
  <div class="hdr">
    <p>Official Communication</p>
  </div>
  <div class="subj"><p>${subject}</p></div>
  <div class="body">
    <p class="greeting">Dear Valued Client,</p>
    <div class="rule"></div>
    <div class="content">${body}</div>
    <div class="help">
      <p class="label">Need help?</p>
      <p>Reply to this email or contact us at
         <a href="mailto:support@PrimeCoreCpt.org">support@PrimeCoreCpt.org</a></p>
    </div>
    <div class="sig">
      <p class="from">Sincerely,</p>
      <p class="name">PrimeCore Capitals Support Team</p>
    </div>
  </div>
  <div class="footer">
    <p>This email was sent to you because you hold an account with PrimeCore Capitals.<br>
       If you did not expect this message, please contact our support team.</p>
    <p class="brand">PrimeCore Capitals</p>
    <p class="copy">&copy; ${new Date().getFullYear()} PrimeCore Capitals. All rights reserved.</p>
  </div>
  <div class="stripe"></div>
</div>
</body>
</html>`;
    }

    function refreshPreview () {
        if (!previewOpen) return;
        const doc = previewFrame.contentDocument || previewFrame.contentWindow.document;
        doc.open();
        doc.write(buildPreviewHtml());
        doc.close();
        // auto-resize
        previewFrame.style.height = '';
        previewFrame.onload = function () {
            previewFrame.style.height =
                (previewFrame.contentWindow.document.body.scrollHeight + 32) + 'px';
        };
    }

    toggleBtn.addEventListener('click', function () {
        previewOpen = !previewOpen;
        previewPanel.style.display = previewOpen ? 'block' : 'none';
        toggleBtn.innerHTML = previewOpen
            ? '<i class="bi bi-eye-slash me-1"></i> Hide Preview'
            : '<i class="bi bi-eye me-1"></i> Preview Email';
        if (previewOpen) refreshPreview();
    });

    quill.on('text-change', refreshPreview);
    subjectInput.addEventListener('input', refreshPreview);
});
</script>
