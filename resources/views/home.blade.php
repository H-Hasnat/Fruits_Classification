<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Fruit Predictor | Upload</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .upload-card {
            max-width: 500px;
            width: 100%;
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            background-color: #ffffff;
        }
        .upload-icon {
            font-size: 4rem;
            color: #198754;
        }
        .custom-file-input {
            border: 2px dashed #198754;
            border-radius: 10px;
            padding: 10px;
            background-color: #f8fff9;
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="card upload-card mx-auto p-4 text-center">
        <div class="card-body">

            <!-- আইকন এবং টাইটেল -->
            <i class="bi bi-cloud-arrow-up-fill upload-icon mb-3"></i>
            <h2 class="card-title fw-bold text-success mb-3">Upload Fruit Images</h2>
            <p class="text-muted mb-4">Select one or multiple images of fruits to let our AI model predict their names.</p>

            <!-- API বা অন্যান্য Error দেখানোর জন্য -->
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- লারাভেল Validation Error দেখানোর জন্য -->
            @if ($errors->any())
                <div class="alert alert-danger text-start">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- আপলোড ফর্ম -->
            <form action="{{ route('predict') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-4 text-start">
                    <label for="formFileMultiple" class="form-label fw-bold text-secondary">Choose Images</label>
                    <input class="form-control form-control-lg custom-file-input" type="file" id="formFileMultiple" name="images[]" multiple accept="image/*" required>
                </div>

                <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill shadow-sm">
                    <i class="bi bi-magic me-2"></i> Predict Now
                </button>
            </form>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
