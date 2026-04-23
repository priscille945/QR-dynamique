<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Dynamic - Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <nav class="navbar">
        <h1>QR Dynamic</h1>
        <div>
            <a href="#">Mes QR Codes</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" style="background:none; border:none; color:white; cursor:pointer; font-size:15px;">
                    Déconnexion
                </button>
            </form>
        </div>
    </nav>

    <div class="container">

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <!-- Formulaire créer QR -->
        <div class="card">
            <h2>+ Nouveau QR Code</h2>
            <form method="POST" action="{{ route('qrcodes.store') }}">
                @csrf
                <div class="form-group">
                    <label>Nom du QR Code</label>
                    <input type="text" name="name" placeholder="Ex: Menu Restaurant" required>
                </div>
                <div class="form-group">
                    <label>URL de destination</label>
                    <input type="url" name="destination_url" placeholder="https://exemple.com" required>
                </div>
                <button type="submit" class="btn">Créer le QR Code</button>
            </form>
        </div>

        <!-- Liste QR Codes -->
        <div class="card">
            <h2>Mes QR Codes</h2>
            <table>
                <thead>
                    <tr>
                        <th>Nom</th>
                        <th>Destination</th>
                        <th>QR Code</th>
                        <th>Lien</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($qrcodes as $qr)
                    <tr>
                        <td>{{ $qr->name }}</td>
                        <td>{{ $qr->destination_url }}</td>
                        <td>
                            {!! \SimpleSoftwareIO\QrCode\Facades\QrCode::size(80)->generate(url('/go/' . $qr->slug)) !!}
                        </td>
                        <td>
                            <a href="{{ url('/go/' . $qr->slug) }}" target="_blank">
                                {{ url('/go/' . $qr->slug) }}
                            </a>
                        </td>
                       <td>
    <a href="{{ route('qrcodes.stats', $qr->id) }}" class="btn btn-success">Stats</a>
    <a href="{{ route('menu.index', $qr->id) }}" class="btn btn-primary">🍽️ Menu</a>
    <form method="POST" action="{{ route('qrcodes.destroy', $qr->id) }}" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Supprimer</button>
    </form>
</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="text-align:center; color:#888;">
                            Aucun QR Code créé pour le moment
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>