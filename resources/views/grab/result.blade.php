<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <title>Result after extract</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .article {
            max-width: 760px;
            margin: 24px auto;
            line-height: 1.75;
        }

        .article img {
            max-width: 100%;
            height: auto;
        }
    </style>
</head>

<body class="bg-light">
    <div class="container py-4">
        <a href="{{ route('grab.form') }}" class="btn btn-link"><button class="btn btn-secondary">Back to form paste
                URL</button></a>

        <div class="article">
            <div class="card-body">
                @if (!empty($data['image']))
                    <img class="my-3 rounded" src="{{ $data['image'] }}" alt="IMG">
                @endif

                <div class="content">
                    {!! $data['content'] !!}
                </div>
            </div>
        </div>
    </div>
</body>

</html>
