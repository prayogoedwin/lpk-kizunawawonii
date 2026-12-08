<x-layouts.app>
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">Kontak</h1>
        <p class="mt-1 text-gray-600 dark:text-gray-400">Bagian hubungi kami dan isi footer.</p>
    </div>

    @if (session('status'))
        <div class="mb-4 rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.contact.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Hubungi kami</h2>
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-heading',
                'label' => 'Judul',
                'nameId' => 'heading_id',
                'nameJa' => 'heading_ja',
                'valueId' => old('heading_id', $contact->heading_id),
                'valueJa' => old('heading_ja', $contact->heading_ja),
            ])
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-intro',
                'label' => 'Pengantar',
                'nameId' => 'intro_id',
                'nameJa' => 'intro_ja',
                'valueId' => old('intro_id', $contact->intro_id),
                'valueJa' => old('intro_ja', $contact->intro_ja),
                'textarea' => true,
                'rows' => 3,
            ])
            <div class="grid gap-4 md:grid-cols-2">
                <label class="block text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Nomor yang tampil</span>
                    <input type="text" name="phone_label" value="{{ old('phone_label', $contact->phone_label) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                </label>
                <label class="block text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">Tautan telepon</span>
                    <input type="text" name="phone_href" value="{{ old('phone_href', $contact->phone_href) }}" placeholder="tel:+6285266668894" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                </label>
            </div>
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-hours',
                'label' => 'Jam layanan',
                'nameId' => 'hours_id',
                'nameJa' => 'hours_ja',
                'valueId' => old('hours_id', $contact->hours_id),
                'valueJa' => old('hours_ja', $contact->hours_ja),
            ])
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-wa',
                'label' => 'Tombol WhatsApp',
                'nameId' => 'whatsapp_label_id',
                'nameJa' => 'whatsapp_label_ja',
                'valueId' => old('whatsapp_label_id', $contact->whatsapp_label_id),
                'valueJa' => old('whatsapp_label_ja', $contact->whatsapp_label_ja),
            ])
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Tautan WhatsApp</span>
                <input type="text" name="whatsapp_url" value="{{ old('whatsapp_url', $contact->whatsapp_url) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                <span class="mt-1 block text-xs text-gray-500">Kosongkan label atau tautan supaya tombol tidak muncul.</span>
            </label>
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Email</span>
                <input type="text" name="email" value="{{ old('email', $contact->email) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-email',
                'label' => 'Tombol email',
                'nameId' => 'email_label_id',
                'nameJa' => 'email_label_ja',
                'valueId' => old('email_label_id', $contact->email_label_id),
                'valueJa' => old('email_label_ja', $contact->email_label_ja),
            ])
        </div>

        <div class="space-y-4 rounded-lg border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-500">Footer</h2>
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Nama lembaga</span>
                <input type="text" name="organization" value="{{ old('organization', $contact->organization) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>
            @include('admin.pages.partials.bilingual', [
                'idPrefix' => 'contact-address',
                'label' => 'Alamat',
                'nameId' => 'address_id',
                'nameJa' => 'address_ja',
                'valueId' => old('address_id', $contact->address_id),
                'valueJa' => old('address_ja', $contact->address_ja),
            ])
            <label class="block text-sm">
                <span class="font-medium text-gray-700 dark:text-gray-300">Hak cipta</span>
                <input type="text" name="copyright" value="{{ old('copyright', $contact->copyright) }}" class="mt-1 w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
            </label>

            <div class="space-y-3">
                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">Tautan footer</p>
                @foreach ($contact->links as $link)
                    <div class="grid gap-2 rounded-md border border-gray-200 p-3 md:grid-cols-[1fr_1fr_1fr_auto] dark:border-gray-700">
                        <input type="hidden" name="links[{{ $link->id }}][id]" value="{{ $link->id }}">
                        <input type="text" name="links[{{ $link->id }}][label_id]" value="{{ old('links.'.$link->id.'.label_id', $link->label_id) }}" placeholder="Label" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                        <input type="text" name="links[{{ $link->id }}][label_ja]" value="{{ old('links.'.$link->id.'.label_ja', $link->label_ja) }}" placeholder="Label Jepang" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                        <input type="text" name="links[{{ $link->id }}][url]" value="{{ old('links.'.$link->id.'.url', $link->url) }}" placeholder="URL" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                        <label class="flex items-center gap-2 text-sm text-red-600"><input type="checkbox" name="remove_links[]" value="{{ $link->id }}"> Hapus</label>
                    </div>
                @endforeach
                <div class="grid gap-2 md:grid-cols-3">
                    <input type="text" name="new_label_id" value="{{ old('new_label_id') }}" placeholder="Tautan baru" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    <input type="text" name="new_label_ja" value="{{ old('new_label_ja') }}" placeholder="Label Jepang" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                    <input type="text" name="new_url" value="{{ old('new_url') }}" placeholder="URL" class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm dark:border-gray-600 dark:bg-gray-900">
                </div>
            </div>
        </div>

        <x-button type="primary">Simpan</x-button>
    </form>
    @include('admin.pages.partials.translate-script')
</x-layouts.app>
