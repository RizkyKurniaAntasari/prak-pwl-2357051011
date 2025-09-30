<div class="overflow-x-auto bg-white shadow-md rounded-lg">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-blue-600 text-white">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold">ID</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Nama</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">NIM</th>
                <th class="px-6 py-3 text-left text-sm font-semibold">Kelas</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-200 text-gray-700">
            @foreach ($users as $u)
                <tr class="hover:bg-gray-100 transition">
                    <td class="px-6 py-4">{{ $u->id }}</td>
                    <td class="px-6 py-4 font-medium">{{ $u->nama }}</td>
                    <td class="px-6 py-4">{{ $u->nim }}</td>
                    <td class="px-6 py-4">{{ $u->nama_kelas }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
