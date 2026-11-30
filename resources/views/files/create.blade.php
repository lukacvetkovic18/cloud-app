@extends('layouts.app')

@section('title', 'New File')

@section('content')

    <a href="{{ route('files.index') }}"
       class="back-link mb-4">

        <i class="bi bi-arrow-left me-2"></i>
        Back to files

    </a>

    <div class="mb-4">

        <h1 class="page-title">Upload New File</h1>

        <p class="page-subtitle">
            Add a new file to your cloud storage.
        </p>

    </div>

    <div class="row">

        <div class="col-xl-8 col-lg-10">

            <div class="app-card">

                <form
                    method="POST"
                    action="{{ route('files.store') }}"
                    enctype="multipart/form-data"
                >

                    @csrf

                    {{-- Upload area --}}
                    <label class="upload-zone" id="uploadZone">

                        <input
                            type="file"
                            name="file"
                            id="fileInput"
                            class="visually-hidden"
                            accept="{{ $allowedExtensions
                                ->map(fn ($extension) => '.' . $extension->name)
                                ->implode(',') }}"
                            required
                        >

                        <div class="upload-icon">
                            <i class="bi bi-cloud-arrow-up"></i>
                        </div>

                        <h5 class="fw-semibold">
                            Drag and drop your file here
                        </h5>

                        <p class="text-secondary">
                            or browse files from your device
                        </p>

                        <span class="btn btn-primary">
                            Browse Files
                        </span>

                        <small class="text-secondary mt-3">
                            Maximum file size: 100 MiB
                        </small>

                    </label>

                    {{-- Selected file --}}
                    <div class="selected-file mt-3 d-none"
                         id="selectedFile">

                        <i class="bi bi-file-earmark fs-3"></i>

                        <div class="flex-grow-1 overflow-hidden">

                            <div class="fw-semibold text-truncate"
                                 id="selectedFileName">
                            </div>

                            <small class="text-secondary"
                                   id="selectedFileSize">
                            </small>

                        </div>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            id="removeFile"
                            aria-label="Remove selected file"
                        >
                            <i class="bi bi-x-lg"></i>
                        </button>

                    </div>

                    {{-- Allowed extensions --}}
                    <div class="mt-4">

                        <h6 class="fw-semibold">
                            Supported file formats
                        </h6>

                        <div class="d-flex flex-wrap gap-2">

                            @foreach ($allowedExtensions as $extension)

                                <div class="supported-file-type"
                                    title="{{ strtoupper($extension->name) }}">

                                    <img
                                        src="{{ asset($extension->icon) }}"
                                        alt="{{ strtoupper($extension->name) }}"
                                    >

                                </div>

                            @endforeach

                        </div>

                    </div>

                    <hr class="my-4">

                    {{-- Available storage --}}
                    <div class="d-flex justify-content-between
                                align-items-center gap-2">

                        <span class="text-secondary">

                            <i class="bi bi-hdd me-2"></i>
                            Available storage

                        </span>

                        <span class="fw-semibold">

                            {{ number_format($availableStorage / 1073741824, 2) }}
                            GiB

                        </span>

                    </div>

                    <hr class="my-4">

                    {{-- Form actions --}}
                    <div class="d-flex justify-content-end gap-2">

                        <a href="{{ route('files.index') }}"
                           class="btn btn-outline-secondary">

                            Cancel

                        </a>

                        <button
                            type="submit"
                            class="btn btn-primary"
                            id="uploadButton"
                            disabled
                        >

                            <i class="bi bi-upload me-2"></i>
                            Upload File

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection

@push('scripts')

<script>
    const uploadZone = document.getElementById('uploadZone');
    const fileInput = document.getElementById('fileInput');

    const selectedFile = document.getElementById('selectedFile');
    const selectedFileName = document.getElementById('selectedFileName');
    const selectedFileSize = document.getElementById('selectedFileSize');

    const removeFile = document.getElementById('removeFile');
    const uploadButton = document.getElementById('uploadButton');

    function updateSelectedFile() {
        const file = fileInput.files[0];

        if (!file) {
            selectedFile.classList.add('d-none');
            uploadButton.disabled = true;
            return;
        }

        selectedFileName.textContent = file.name;

        selectedFileSize.textContent =
            (file.size / 1048576).toFixed(2) + ' MiB';

        selectedFile.classList.remove('d-none');
        uploadButton.disabled = false;
    }

    fileInput.addEventListener('change', updateSelectedFile);

    uploadZone.addEventListener('dragover', function (event) {
        event.preventDefault();

        uploadZone.classList.add('dragging');
    });

    uploadZone.addEventListener('dragleave', function () {
        uploadZone.classList.remove('dragging');
    });

    uploadZone.addEventListener('drop', function (event) {
        event.preventDefault();

        uploadZone.classList.remove('dragging');

        if (event.dataTransfer.files.length > 0) {
            const transfer = new DataTransfer();

            transfer.items.add(event.dataTransfer.files[0]);

            fileInput.files = transfer.files;

            updateSelectedFile();
        }
    });

    removeFile.addEventListener('click', function () {
        fileInput.value = '';

        updateSelectedFile();
    });
</script>

@endpush