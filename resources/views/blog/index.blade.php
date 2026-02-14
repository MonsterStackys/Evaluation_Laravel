<div class="container mt-4">
    <div class="d-flex justify-content-between mb-3">
        <h2>Gestion des Articles</h2>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Ajouter un article</a>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Catégorie</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($articles as $article)
            <tr>
                <td>{{ $article->title }}</td>
                <td>{{ $article->category->name }}</td>
                <td>
                    <span class="badge {{ $article->is_published ? 'bg-success' : 'bg-warning' }}">
                        {{ $article->is_published ? 'Publié' : 'Brouillon' }}
                    </span>
                </td>
                <td>
                    <form action="{{ route('articles.destroy', $article) }}" method="POST">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Supprimer</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>