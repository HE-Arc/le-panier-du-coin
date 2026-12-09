@if ($errors->any())
    <div class="mb-6 rounded-2xl border border-terracotta-200 bg-terracotta-50 p-4 text-sm text-terracotta-700" role="alert">
        <p class="font-semibold">Le formulaire contient des erreurs :</p>
        <ul class="mt-2 list-inside list-disc space-y-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif