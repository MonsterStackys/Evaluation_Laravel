<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>{{ $article->title }}</title>
</head>
<body class="bg-light">
    <nav class="navbar navbar-light bg-white shadow-sm mb-5">
        <div class="container">
            <a class="navbar-brand" href="{{ route('home') }}">← Retour à l'accueil</a>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <article class="card shadow-sm border-0">
                    <div class="card-body p-5">
                        <span class="badge bg-primary mb-3">{{ $article->category->name }}</span>
                        
                        <h1 class="display-4 fw-bold mb-4">{{ $article->title }}</h1>
                        
                        <p class="text-muted small">
                            Publié le {{ $article->created_at->format('d/m/Y') }}
                        </p>
                        
                        <hr class="my-4">

                        <div class="article-content fs-5" style="line-height: 1.8;">
                            {!! nl2br(e($article->content)) !!}
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>

    <footer class="text-center py-5 text-muted">
        &copy; 2026 - Plateforme Blogging Laravel
    </footer>
</body>
</html>