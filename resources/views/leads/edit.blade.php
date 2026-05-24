<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Data Lead: ') }} {{ $lead->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form action="{{ route('leads.update', $lead->id) }}" method="POST">
                        @csrf
                        @method('PUT') <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Nama Leads</label>
                                <input type="text" name="name" value="{{ $lead->name }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Nomor WhatsApp</label>
                                <input type="text" name="whatsapp" value="{{ $lead->whatsapp }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            </div>
                        </div>

                        <div class="mb-4 p-4 bg-gray-50 border rounded-lg">
                            <label class="block text-sm font-bold text-gray-700 mb-2">Update Status Lead</label>
                            <select name="status" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                <option value="New" {{ $lead->status == 'New' ? 'selected' : '' }}>New - Kontak yg baru ditambahkan</option>
                                <option value="Contacted" {{ $lead->status == 'Contacted' ? 'selected' : '' }}>Contacted - Sudah dihubungi</option>
                                <option value="Cold" {{ $lead->status == 'Cold' ? 'selected' : '' }}>Cold - Tidak ada respon</option>
                                <option value="Potential" {{ $lead->status == 'Potential' ? 'selected' : '' }}>Potential - Memiliki kebutuhan</option>
                                <option value="Hot" {{ $lead->status == 'Hot' ? 'selected' : '' }}>Hot - Tertarik</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Sumber Lead</label>
                            <input type="text" name="source" value="{{ $lead->source }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Instansi / Pemda</label>
                            <input type="text" name="institution" value="{{ $lead->institution }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" value="{{ $lead->email }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700">Domisili</label>
                                <input type="text" name="domicile" value="{{ $lead->domicile }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Kebutuhan Barang</label>
                            <input type="text" name="needs" value="{{ $lead->needs }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <a href="{{ route('leads.index') }}" class="mr-4 text-sm text-gray-600 hover:text-gray-900">Batal</a>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Update Lead</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>