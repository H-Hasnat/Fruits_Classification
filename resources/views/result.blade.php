<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prediction Results | AI Fruit Classifier</title>
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .fruit-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: none;
            border-radius: 15px;
            overflow: hidden;
        }
        .fruit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }
        .card-img-top {
            height: 220px;
            object-fit: cover;
            border-bottom: 3px solid #198754;
        }
        .prediction-badge {
            font-size: 1.1rem;
            padding: 8px 15px;
            border-radius: 30px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <div class="text-center mb-5">
        <h1 class="fw-bold text-success">🎯 Prediction Results</h1>
        <p class="text-muted">Below are the uploaded images and the AI model's output</p>

        @if(isset($overall_accuracy))
        <div class="d-flex justify-content-center mt-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px; background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%); max-width: 400px; width: 100%;">
                <div class="card-body text-center py-3">
                    <h6 class="text-success fw-bold text-uppercase mb-1">Overall Model Accuracy</h6>
                    <h2 class="fw-bold text-dark mb-0">
                        <i class="bi bi-graph-up-arrow text-success me-2"></i>{{ $overall_accuracy }}%
                    </h2>
                </div>
            </div>
        </div>
        @endif
    </div>

    @if(isset($results) && count($results) > 0)
        <!-- Bootstrap Grid System -->
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4 justify-content-center">

            @foreach($results as $result)
                <div class="col">
                    <div class="card fruit-card h-100 shadow-sm">

                        <!-- Fruit Image -->
                        <img src="data:{{ $result['mime_type'] }};base64,{{ $result['image_data'] }}" class="card-img-top" alt="Uploaded Image">

                        <div class="card-body text-center">
    <p class="text-muted small mb-2 text-truncate" title="{{ $result['filename'] }}">
        <i class="bi bi-file-earmark"></i> {{ $result['filename'] }}
    </p>

    <h5 class="card-title fw-bold text-dark mt-2">
        {{ $result['prediction'] }}
    </h5>

    @if(isset($result['accuracy']))
    <div class="mt-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small text-muted fw-bold">Accuracy</span>
            <span class="small fw-bold {{ $result['accuracy'] > 80 ? 'text-success' : ($result['accuracy'] > 50 ? 'text-warning' : 'text-danger') }}">
                {{ $result['accuracy'] }}%
            </span>
        </div>
        <div class="progress" style="height: 8px;">
            <div class="progress-bar {{ $result['accuracy'] > 80 ? 'bg-success' : ($result['accuracy'] > 50 ? 'bg-warning' : 'bg-danger') }}"
                 role="progressbar"
                 style="width: {{ $result['accuracy'] }}%;"
                 aria-valuenow="{{ $result['accuracy'] }}"
                 aria-valuemin="0"
                 aria-valuemax="100">
            </div>
        </div>
    </div>
    @endif

    <span class="badge bg-success prediction-badge mt-3">Match Found</span>
</div>



                    </div>
                </div>
            @endforeach

        </div>
    @else
        <div class="card mx-auto shadow-sm border-0" style="max-width: 600px; border-radius: 15px;">
            <div class="card-body text-center p-5">
                <i class="bi bi-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                <h4 class="mt-3 fw-bold">No Results Found!</h4>
                <p class="text-muted">We couldn't process the images. Please try again or check if the Python API server is running.</p>
                <a href="{{ route('home') }}" class="btn btn-danger rounded-pill px-4">Try Again</a>
            </div>
        </div>
    @endif

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-lg btn-outline-success rounded-pill px-5 py-2 shadow-sm">
            <i class="bi bi-arrow-left-circle me-2"></i> Back to Upload
        </a>
    </div>

</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
