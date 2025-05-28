
@extends('admin.admin_sidebar')

@section('content')
    <div class="flex items-center mb-4 mt-2">
        <a href="{{ url('/admin/dashboard')}}" class="mr-3 flex-shrink-0" title="Back">
             <img src="{{ asset('icons/back.png') }}" alt="Back" class="w-7 h-7 hover:opacity-80 transition" />
        </a>
        <h1 class="font-freeman text-2xl" style="color: #0F9E99;">Claim Requests</h1>
    </div>
    <table class="min-w-full border-separate border-spacing-2 border-2 rounded-lg shadow">
        <thead>
            <tr>
                <th class="border border-gray-300 px-4 py-2 text-center" style="background-color: #0F9E99; color: white;">ClaimID</th>
                <th class="border border-gray-300 px-4 py-2 text-center" style="background-color: #0F9E99; color: white;">Claimed By</th>
                <th class="border border-gray-300 px-4 py-2 text-center" style="background-color: #0F9E99; color: white;">ItemID</th>
                <th class="border border-gray-300 px-4 py-2 text-center" style="background-color: #0F9E99; color: white;">Action</th>
                <th class="border border-gray-300 px-4 py-2 text-center" style="background-color: #0F9E99; color: white;">Status</th>
            </tr>
        </thead>
        <tbody id="claimsTableBody">
            @foreach ($claims as $claim)
                <tr>
                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $claim->ClaimID }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $claim->UserID }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">{{ $claim->ItemID }}</td>
                    <td class="border border-gray-300 px-4 py-2 text-center">
                        <a href="{{ route('admin.claims.show', ['id' => $claim->ClaimID]) }}">
                            <button class="px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white rounded transition">Details</button>
                        </a>
                    </td>
                    <td class="border border-gray-300 px-4 py-2 text-center">
                        @if(strtolower($claim->ClaimStatus) === 'claimed')
                            <span class="px-3 py-1 rounded font-semibold" style="background-color: #2AD43B; color: white;">Claimed</span>
                        @else
                            <span class="px-3 py-1 rounded font-semibold" style="background-color: #0F9E99; color: #FFFFFF;">{{ ucfirst($claim->ClaimStatus) }}</span>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex justify-end items-center mt-4 gap-2">
        <button id="prevPage" class="px-4 py-1" style="border: 2px solid #0F9E99; border-radius: 5px; background-color: #0F9E99; color: white;">Previous</button>
        <span id="pageInfo" class="mx-2 text-[#0F9E99]"></span>
        <button id="nextPage" class="px-4 py-1" style="border: 2px solid #0F9E99; border-radius: 5px; background-color: #0F9E99; color: white;">Next</button>
    </div>
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const rowsPerPage = 10;
        const tableBody = document.getElementById('claimsTableBody');
        const rows = Array.from(tableBody.querySelectorAll('tr'));
        const totalRows = rows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);

        let currentPage = 1;

        const prevBtn = document.getElementById('prevPage');
        const nextBtn = document.getElementById('nextPage');
        const pageInfo = document.getElementById('pageInfo');

        function renderPage(page) {
            currentPage = page;
            rows.forEach(row => row.style.display = 'none');
            const start = (page - 1) * rowsPerPage;
            const end = start + rowsPerPage;
            rows.slice(start, end).forEach(row => row.style.display = '');
            prevBtn.disabled = currentPage === 1;
            nextBtn.disabled = currentPage === totalPages;
            pageInfo.textContent = `Page ${currentPage} of ${totalPages}`;
        }

        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) renderPage(currentPage - 1);
        });

        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) renderPage(currentPage + 1);
        });

        renderPage(1);
    });
    </script>
@endsection