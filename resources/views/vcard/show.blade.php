<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $vcard->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-slate-800 to-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl shadow-2xl p-8 max-w-sm w-full">
        <div class="text-center mb-6">
            <div class="w-20 h-20 bg-indigo-600 rounded-full flex items-center justify-center mx-auto mb-4 text-white text-3xl font-bold">
                {{ strtoupper(substr($vcard->name, 0, 1)) }}
            </div>
            <h1 class="text-2xl font-extrabold text-slate-800">{{ $vcard->name }}</h1>
            <p class="text-indigo-600 font-semibold">{{ $vcard->poste }}</p>
            <p class="text-slate-500 text-sm">{{ $vcard->company }}</p>
        </div>

        <div class="space-y-3">
            <a href="tel:{{ $vcard->phone }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-indigo-50 transition">
                <span class="text-2xl">📞</span>
                <span class="text-slate-700 font-medium">{{ $vcard->phone }}</span>
            </a>
            <a href="mailto:{{ $vcard->email }}" class="flex items-center gap-3 p-3 bg-slate-50 rounded-xl hover:bg-indigo-50 transition">
                <span class="text-2xl">✉️</span>
                <span class="text-slate-700 font-medium">{{ $vcard->email }}</span>
            </a>
        </div>

        <div class="mt-6 text-center text-xs text-slate-400">
            Scanné via QR Code Dynamique
        </div>
    </div>
</body>
</html>
