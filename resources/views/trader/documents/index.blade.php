@extends('layouts.app')

@section('title', 'My Documents')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2><i class="bi bi-file-earmark-text me-2"></i>My Documents</h2>
                <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#uploadDocumentModal">
                    <i class="bi bi-upload me-1"></i>Upload Document
                </button>
            </div>

            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <!-- Document Status Legend -->
            <div class="card mb-4">
                <div class="card-body">
                    <h6 class="card-title">Document Status Legend:</h6>
                    <span class="badge bg-success me-2"><i class="bi bi-check-circle"></i> Verified</span>
                    <span class="badge bg-warning text-dark me-2"><i class="bi bi-hourglass-split"></i> Pending</span>
                    <span class="badge bg-danger me-2"><i class="bi bi-x-circle"></i> Rejected</span>
                </div>
            </div>

            <!-- Documents Table -->
            <div class="card">
                <div class="card-body">
                    @if($documents->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Document Type</th>
                                    <th>Document Number</th>
                                    <th>File Name</th>
                                    <th>Status</th>
                                    <th>Uploaded</th>
                                    <th>Remarks</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($documents as $document)
                                <tr>
                                    <td>
                                        <strong>{{ $document->getDocumentTypeNameAttribute() }}</strong>
                                    </td>
                                    <td>{{ $document->document_number ?? 'N/A' }}</td>
                                    <td>
                                        <small>{{ Str::limit($document->document_name, 30) }}</small>
                                        <br>
                                        <small class="text-muted">{{ number_format($document->file_size / 1024, 2) }}
                                            KB</small>
                                    </td>
                                    <td>
                                        @if($document->verification_status ==
                                        App\Models\TraderDocument::STATUS_VERIFIED)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle"></i> Verified
                                        </span>
                                        @if($document->verified_at)
                                        <br><small class="text-muted">{{ $document->verified_at->format('d M Y')
                                            }}</small>
                                        @endif
                                        @elseif($document->verification_status ==
                                        App\Models\TraderDocument::STATUS_REJECTED)
                                        <span class="badge bg-danger">
                                            <i class="bi bi-x-circle"></i> Rejected
                                        </span>
                                        @else
                                        <span class="badge bg-warning text-dark">
                                            <i class="bi bi-hourglass-split"></i> Pending
                                        </span>
                                        @endif
                                    </td>
                                    <td>
                                        <small>{{ $document->created_at->format('d M Y') }}</small>
                                        <br>
                                        <small class="text-muted">{{ $document->created_at->format('h:i A') }}</small>
                                    </td>
                                    <td>
                                        @if($document->rejection_reason)
                                        <small class="text-danger">{{ Str::limit($document->rejection_reason, 50)
                                            }}</small>
                                        @elseif($document->admin_remarks)
                                        <small class="text-success">{{ Str::limit($document->admin_remarks, 50)
                                            }}</small>
                                        @else
                                        <small class="text-muted">-</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('trader.documents.show', $document) }}"
                                                class="btn btn-sm btn-outline-primary" target="_blank"
                                                title="View Document">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            @if($document->verification_status !=
                                            App\Models\TraderDocument::STATUS_VERIFIED)
                                            <button type="button" class="btn btn-sm btn-outline-warning"
                                                data-bs-toggle="modal"
                                                data-bs-target="#reuploadModal{{ $document->id }}"
                                                title="Re-upload Document">
                                                <i class="bi bi-arrow-repeat"></i>
                                            </button>

                                            <form action="{{ route('trader.documents.destroy', $document) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this document?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"
                                                    title="Delete Document">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- Re-upload Modal for each document -->
                                <div class="modal fade" id="reuploadModal{{ $document->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <form action="{{ route('trader.documents.reupload', $document) }}"
                                                method="POST" enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Re-upload: {{
                                                        $document->getDocumentTypeNameAttribute() }}</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    @if($document->rejection_reason)
                                                    <div class="alert alert-danger">
                                                        <strong>Rejection Reason:</strong><br>
                                                        {{ $document->rejection_reason }}
                                                    </div>
                                                    @endif

                                                    <div class="mb-3">
                                                        <label for="document_number{{ $document->id }}"
                                                            class="form-label">Document Number</label>
                                                        <input type="text" class="form-control"
                                                            id="document_number{{ $document->id }}"
                                                            name="document_number"
                                                            value="{{ $document->document_number }}">
                                                    </div>

                                                    <div class="mb-3">
                                                        <label for="document_file{{ $document->id }}"
                                                            class="form-label">Upload New File <span
                                                                class="text-danger">*</span></label>
                                                        <input type="file" class="form-control"
                                                            id="document_file{{ $document->id }}" name="document_file"
                                                            accept=".pdf,.jpg,.jpeg,.png" required>
                                                        <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG (Max
                                                            5MB)</small>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Cancel</button>
                                                    <button type="submit" class="btn btn-primary">
                                                        <i class="bi bi-upload"></i> Re-upload
                                                    </button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="bi bi-file-earmark-x text-muted" style="font-size: 4rem;"></i>
                        <p class="text-muted mt-3">No documents uploaded yet.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                            data-bs-target="#uploadDocumentModal">
                            <i class="bi bi-upload me-1"></i>Upload Your First Document
                        </button>
                    </div>
                    @endif
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Upload Document Modal -->
<div class="modal fade" id="uploadDocumentModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('trader.documents.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Upload New Document</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="document_type" class="form-label">Document Type <span
                                class="text-danger">*</span></label>
                        <select class="form-select @error('document_type') is-invalid @enderror" id="document_type"
                            name="document_type" required>
                            <option value="">Select Document Type</option>
                            @foreach($documentTypes as $key => $type)
                            <option value="{{ $key }}">{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('document_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_number" class="form-label">Document Number</label>
                        <input type="text" class="form-control @error('document_number') is-invalid @enderror"
                            id="document_number" name="document_number" placeholder="e.g., PAN Number, GST Number">
                        @error('document_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="document_file" class="form-label">Upload File <span
                                class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('document_file') is-invalid @enderror"
                            id="document_file" name="document_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Accepted: PDF, JPG, JPEG, PNG (Max 5MB)</small>
                        @error('document_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-upload"></i> Upload
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection