<x-app-layout>
    <x-section>
        <header>
            <h2 class="text-lg font-medium text-gray-900">
                Edit Scan: {{ $scan->name }}
            </h2>
        </header>

        <form action="{{ route('admin.scan.update', $scan->id) }}" method="POST" enctype="multipart/form-data">
        @method("PATCH")
        @csrf

            <div class="space-y-4">
                <!-- Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $scan->name) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <!-- Phone -->
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $scan->phone) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <!-- Description -->
                <div>
                    <label for="Description" class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea id="Description" name="Description"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">{{ old('Description', $scan->Description) }}</textarea>
                </div>

                <!-- Date of Scan -->
                <div>
                    <label for="DateNotaayoScan" class="block text-sm font-medium text-gray-700">Date of Scan</label>
                    <input type="date" id="DateNotaayoScan" name="DateNotaayoScan" value="{{ old('DateNotaayoScan', $scan->DateNotaayoScan) }}"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                </div>

                <!-- File upload (optional) -->
                <div>
                    <label for="FilePDForDocs" class="block text-sm font-medium text-gray-700">Upload PDF/Doc file (optional)</label>
                    <input type="file" id="FilePDForDocs" name="FilePDForDocs" accept=".pdf,.doc,.docx"
                        class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">

                    <!-- Show current file if exists -->
                    @if($scan->FilePDForDocs)
                        <div class="mt-2">
                            <a href="{{ asset('storage/' . $scan->FilePDForDocs) }}" class="text-blue-600" target="_blank">
                                Current File: View or Download
                            </a>
                        </div>
                    @endif
                </div>

                <!-- Submit button -->
                <div class="pt-4">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Update Scan
                    </button>
                </div>
            </div>
        </form>
    </x-section>
</x-app-layout>
