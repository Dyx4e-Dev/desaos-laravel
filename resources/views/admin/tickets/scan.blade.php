<x-dashboard-layout>
    <div class="sm:flex sm:items-center sm:justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">Scan QR Ticket</h1>
            <p class="mt-2 text-sm text-gray-500">Scan customer QR codes to validate and check them in.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="rounded-md bg-green-50 p-4 mb-6">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd" /></svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif
    
    @if ($errors->any())
        <div class="rounded-md bg-red-50 p-4 mb-6">
            <div class="flex">
                <div class="ml-3">
                    <h3 class="text-sm font-medium text-red-800">Validation Error</h3>
                    <div class="mt-2 text-sm text-red-700">
                        <ul role="list" class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Camera Scanner Mock -->
        <div class="bg-white p-8 rounded-2xl shadow-sm ring-1 ring-gray-200 flex flex-col items-center justify-center min-h-[400px]">
            <div class="border-4 border-dashed border-gray-300 w-full max-w-sm aspect-square flex flex-col items-center justify-center rounded-xl bg-gray-50">
                <svg class="h-16 w-16 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                <p class="text-gray-500 font-medium">Camera Scanner Pending</p>
                <p class="text-xs text-gray-400 mt-2 text-center px-4">In a real app, JS scanner (e.g. html5-qrcode) runs here to auto-capture.</p>
            </div>
        </div>

        <!-- Manual Entry -->
        <div class="bg-white p-8 rounded-2xl shadow-sm ring-1 ring-gray-200">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Manual Entry / Check-in</h3>
            <p class="text-sm text-gray-500 mb-6">Enter the ticket code directly to validate and mark it as used.</p>

            <form action="#" method="POST" id="manualCheckinForm">
                @csrf
                <div class="mb-4">
                    <label for="ticket_code" class="block text-sm font-medium leading-6 text-gray-900">Ticket Code</label>
                    <div class="mt-2">
                        <input type="text" name="ticket_code" id="ticket_code" class="block w-full rounded-md border-0 py-2.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-indigo-600 sm:text-sm sm:leading-6 font-mono uppercase" placeholder="TKT-YYYYMMDD-XXXX">
                    </div>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full rounded-md bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                        Check-in Customer
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script to rewrite action URL based on input -->
    <script>
        document.getElementById('manualCheckinForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const code = document.getElementById('ticket_code').value.toUpperCase();
            if(!code) return;
            this.action = `/admin/tickets/${code}/check-in`;
            this.submit();
        });
    </script>
</x-dashboard-layout>
