<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Menu QR</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <h1>Gestion des articles : {{ $qrCode->name }}</h1>
        <a href="{{ route('dashboard') }}" class="btn">Retour au Dashboard</a>

        <div style="text-align:center; margin:20px auto; padding:20px; border:2px dashed #3498db; background:white; width:fit-content; margin-left:auto; margin-right:auto;">
            <h3>QR Code de votre Menu</h3>
            <div style="display:flex; justify-content:center; align-items:center;">
                {!! $qrCodeImage !!}
            </div>
            <p style="color:#666; margin-top:10px;">Scannez pour voir la carte client</p>
        </div>

        <div class="card" style="margin-top: 20px;">
            <table>
                <thead>
                    <tr><th>Nom</th><th>Prix</th><th>Statut</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @foreach($menuItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->price }} FCFA</td>
                        <td>
                            @if($item->is_available)
                                <span style="color:green;">En stock</span>
                            @else
                                <span style="color:red;">Rupture</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('menu.toggle', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn">
                                    {{ $item->is_available ? 'Mettre en rupture' : 'Remettre en stock' }}
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
