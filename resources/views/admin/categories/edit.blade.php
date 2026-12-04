<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kategori | Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F6FC] text-[#252044]">

<div class="min-h-screen p-6 md:p-10">
    <div class="max-w-3xl mx-auto">

        <a href="{{ route('admin.categories.index') }}"
           class="text-sm text-purple-600 hover:underline">
            ← Kembali ke Daftar Kategori
        </a>

        <h1 class="text-2xl font-bold mt-5">Edit Kategori</h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi kategori kompetisi.
        </p>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mt-7">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6">
                    <ul class="list-disc ml-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.categories.update', $category->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Nama Kategori *
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $category->name) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">
                            Deskripsi Kategori
                        </label>

                        <textarea name="description"
                                  rows="4"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-purple-300">{{ old('description', $category->description) }}</textarea>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">

                    <a href="{{ route('admin.categories.index') }}"
                       class="px-6 py-3 rounded-full border border-gray-200 text-gray-600 hover:bg-gray-50">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-full bg-[#7135D8] text-white font-semibold hover:bg-[#5B27B5] transition">
                        Simpan Perubahan
                    </button>

                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>
