<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Manajemen Leads') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50" role="alert">
                {{ session('success') }}
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex justify-between items-center mb-6 gap-4 flex-wrap">
                        <div class="flex items-center space-x-2">
                            <span class="text-sm font-medium text-gray-700">Urutkan:</span>
                            <a href="{{ route('leads.index', ['sort' => 'asc']) }}" class="px-3 py-1 bg-gray-200 rounded text-sm {{ $sort == 'asc' ? 'bg-blue-500 text-black' : '' }}">A-Z</a>
                            <a href="{{ route('leads.index', ['sort' => 'desc']) }}" class="px-3 py-1 bg-gray-200 rounded text-sm {{ $sort == 'desc' ? 'bg-blue-500 text-black' : '' }}">Z-A</a>
                        </div>

                        @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                        <div class="flex space-x-3 items-center">
                            <form action="{{ route('leads.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-2">
                                @csrf
                                <input type="file" name="file_import" accept=".csv" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-green-50 file:text-green-700 hover:file:bg-green-100" required>
                                <button type="submit" class="px-4 py-2 bg-green-600 text-black rounded text-sm font-semibold hover:bg-green-700">Import CSV</button>
                            </form>

                            <a href="{{ route('leads.create') }}" class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700 font-semibold text-sm">+ Tambah Lead</a>
                        </div>
                        @endif
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3">Nama Leads</th>
                                    <th class="px-4 py-3">Nomor WhatsApp</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Instansi/Pemda</th>
                                    <th class="px-4 py-3">Domisili</th>
                                    <th class="px-4 py-3">Kebutuhan</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3">Sumber</th>
                                    <th class="px-4 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($leads as $lead)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $lead->name }}</td>
                                    <td class="px-4 py-3">{{ $lead->whatsapp }}</td>
                                    <td class="px-4 py-3">{{ $lead->email ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $lead->institution ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $lead->domicile ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $lead->needs ?? '-' }}</td>
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full 
                                                {{ $lead->status == 'New' ? 'bg-blue-100 text-blue-800' : '' }}
                                                {{ $lead->status == 'Hot' ? 'bg-red-100 text-red-800' : '' }}
                                                {{ $lead->status == 'Cold' ? 'bg-gray-100 text-gray-800' : '' }}
                                                {{ $lead->status == 'Potential' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                                {{ $lead->status == 'Contacted' ? 'bg-green-100 text-green-800' : '' }}">
                                            {{ $lead->status }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">{{ $lead->source }}</td>
                                    <td class="px-4 py-3 flex space-x-2">
                                        @if(auth()->user()->role !== 'agent')
                                        <a href="{{ route('leads.edit', $lead->id) }}" class="text-blue-600 hover:underline">Edit</a>
                                        @else
                                        <form action="{{ route('leads.update-status', $lead->id) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()"
                                                class="text-sm border-gray-300 rounded-lg shadow-sm focus:ring-blue-500 focus:border-blue-500">
                                                <option value="new" {{ $lead->status == 'new' ? 'selected' : '' }}>New</option>
                                                <option value="contacted" {{ $lead->status == 'contacted' ? 'selected' : '' }}>Contacted</option>
                                                <option value="qualified" {{ $lead->status == 'qualified' ? 'selected' : '' }}>Qualified</option>
                                                <option value="lost" {{ $lead->status == 'lost' ? 'selected' : '' }}>Lost</option>
                                                <option value="won" {{ $lead->status == 'won' ? 'selected' : '' }}>Won</option>
                                            </select>
                                        </form>

                                        @endif

                                        @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                                        <form action="{{ route('leads.destroy', $lead->id) }}" method="POST" onsubmit="return confirm('Yakin hapus?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded text-xs hover:bg-red-700">Hapus</button>
                                        </form>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-4 text-center text-gray-500">Belum ada data leads.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $leads->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>