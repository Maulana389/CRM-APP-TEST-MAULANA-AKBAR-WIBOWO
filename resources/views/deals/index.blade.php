<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Klien Deal') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-screen-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    @if(in_array(auth()->user()->role, ['superadmin', 'admin']))
                    <div class="flex justify-end mb-4">
                        <form action="{{ route('deals.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center space-x-2 bg-gray-50 p-2 rounded-lg border border-gray-200">
                            @csrf
                            <span class="text-sm font-semibold text-gray-700 ml-2">Import Deals:</span>
                            <input type="file" name="file_import" accept=".csv" required class="block text-sm text-gray-500 file:mr-4 file:py-1 file:px-3 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <button type="submit" class="px-3 py-1.5 bg-blue-600 text-white rounded text-sm font-semibold hover:bg-blue-700 transition">Upload CSV</button>
                        </form>
                    </div>
                    @endif

                    <form method="GET" action="{{ route('deals.index') }}" class="mb-6 bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-end">

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal</label>
                                <select name="date" class="block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Semua Tanggal</option>
                                    @for($i = 1; $i <= 31; $i++)
                                        <option value="{{ $i }}" {{ request('date') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                        @endfor
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Bulan</label>
                                <select name="month" class="block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Semua Bulan</option>
                                    @foreach(['01'=>'Januari', '02'=>'Februari', '03'=>'Maret', '04'=>'April', '05'=>'Mei', '06'=>'Juni', '07'=>'Juli', '08'=>'Agustus', '09'=>'September', '10'=>'Oktober', '11'=>'November', '12'=>'Desember'] as $num => $name)
                                    <option value="{{ $num }}" {{ request('month') == $num ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Tahun</label>
                                <select name="year" class="block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Semua Tahun</option>
                                    @php $currentYear = date('Y'); @endphp
                                    @for($y = $currentYear; $y >= $currentYear - 5; $y--)
                                    <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-medium text-gray-700 mb-1">Sort Omzet</label>
                                <select name="sort_omzet" class="block w-full rounded-md border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="desc" {{ $sortOmzet == 'desc' ? 'selected' : '' }}>Tertinggi ke Terendah</option>
                                    <option value="asc" {{ $sortOmzet == 'asc' ? 'selected' : '' }}>Terendah ke Tertinggi</option>
                                </select>
                            </div>

                            <div>
                                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded text-sm font-semibold hover:bg-blue-700 transition">
                                    Terapkan Filter
                                </button>
                            </div>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-500 whitespace-nowrap">
                            <thead class="text-xs text-gray-700 uppercase bg-gray-100">
                                <tr>
                                    <th class="px-4 py-3">Nama Klien</th>
                                    <th class="px-4 py-3">No. WhatsApp</th>
                                    <th class="px-4 py-3">Email</th>
                                    <th class="px-4 py-3">Instansi/Pemda</th>
                                    <th class="px-4 py-3">Domisili</th>
                                    <th class="px-4 py-3">Pembelian Barang</th>
                                    <th class="px-4 py-3">Nominal Omzet</th>
                                    <th class="px-4 py-3">Metode Pembayaran</th>
                                    <th class="px-4 py-3">Tgl Transaksi</th>
                                    <th class="px-4 py-3">Nama Sales</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($deals as $deal)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-3 font-medium text-gray-900">{{ $deal->lead->name ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $deal->lead->whatsapp ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $deal->lead->email ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $deal->lead->institution ?? '-' }}</td>
                                    <td class="px-4 py-3">{{ $deal->lead->domicile ?? '-' }}</td>

                                    <td class="px-4 py-3 font-medium text-blue-600">{{ $deal->product_name }}</td>

                                    <td class="px-4 py-3 font-bold text-emerald-600">Rp {{ number_format($deal->revenue, 0, ',', '.') }}</td>

                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $deal->payment_type == 'full_payment' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            {{ $deal->payment_type == 'full_payment' ? 'Full Payment' : 'Termin' }}
                                        </span>

                                        <div class="text-[11px] text-gray-500 mt-1 font-medium uppercase tracking-wider">
                                            Via {{ $deal->payment_method }}
                                        </div>
                                    </td>

                                    <td class="px-4 py-3">
                                        {{ \Carbon\Carbon::parse($deal->transaction_date)->translatedFormat('d F Y') }}
                                    </td>

                                    <td class="px-4 py-3 font-medium text-gray-700">{{ $deal->sales->name ?? 'Sales Dihapus' }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="10" class="px-4 py-8 text-center text-gray-500">Tidak ada data deal yang ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $deals->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>