<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Kompetisi | Competition Seeker</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#F7F6FC] text-[#252044]">

<div class="min-h-screen p-6 md:p-10">
    <div class="max-w-4xl mx-auto">

        <a href="{{ route('admin.dashboard') }}"
           class="text-sm text-purple-600 hover:underline">
            ← Kembali ke Dashboard
        </a>

        <h1 class="text-2xl font-bold mt-5">Edit Kompetisi</h1>
        <p class="text-sm text-gray-500 mt-1">
            Perbarui informasi kompetisi yang sudah terdaftar.
        </p>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8 mt-7">

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-600 rounded-xl p-4 mb-6">
                    <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                    <ul class="list-disc ml-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.competitions.update', $competition->id) }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Nama Kompetisi *</label>
                        <input type="text" name="title"
                               value="{{ old('title', $competition->title) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Kategori *</label>
                        <select name="category_id" required
                                class="w-full border border-gray-200 rounded-xl px-4 py-3">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id', $competition->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Penyelenggara *</label>
                        <input type="text" name="organizer"
                               value="{{ old('organizer', $competition->organizer) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Deskripsi *</label>
                        <textarea name="description" rows="4" required
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3">{{ old('description', $competition->description) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Persyaratan Peserta</label>
                        <textarea name="requirements" rows="3"
                                  class="w-full border border-gray-200 rounded-xl px-4 py-3">{{ old('requirements', $competition->requirements) }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Hadiah</label>
                        <input type="text" name="prize"
                               value="{{ old('prize', $competition->prize) }}"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-semibold mb-2">Tanggal Mulai *</label>
                            <input type="date" name="start_date"
                                   value="{{ old('start_date', $competition->start_date) }}"
                                   required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Deadline Pendaftaran *</label>
                            <input type="date" name="deadline"
                                   value="{{ old('deadline', $competition->deadline) }}"
                                   required
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Link Pendaftaran *</label>
                        <input type="url" name="registration_link"
                               value="{{ old('registration_link', $competition->registration_link) }}"
                               required
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Poster Kompetisi</label>

                        @if ($competition->image)
                            <img src="{{ asset('storage/' . $competition->image) }}"
                                 alt="Poster kompetisi"
                                 class="w-36 h-44 object-cover rounded-xl mb-3">
                        @endif

                        <input type="file" name="image"
                               accept="image/png,image/jpeg,image/webp"
                               class="w-full border border-gray-200 rounded-xl px-4 py-3">

                        <p class="text-xs text-gray-400 mt-2">
                            Kosongkan jika tidak ingin mengganti poster. Maksimal 2 MB.
                        </p>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-8 pt-6 border-t">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-6 py-3 rounded-full border border-gray-200 text-gray-600">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-6 py-3 rounded-full bg-[#7135D8] text-white font-semibold hover:bg-[#5B27B5]">
                        Simpan Perubahan
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

</body>
</html>