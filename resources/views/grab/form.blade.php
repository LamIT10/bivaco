<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Extract Article</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
    <div class="container py-5">
        <div class="card">
            <div class="card-body">
                <h1 class="h4 mb-3">Paste URL</h1>
                <form action="{{ route('grab.submit') }}" method="post">
                    @csrf
                    <div class="mb-3">
                        <input name="url" type="url" class="form-control"
                            value="{{ old('url') }}" required>
                        @error('url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button class="btn btn-success">Submit</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>
