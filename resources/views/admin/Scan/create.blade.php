<x-app-layout>
    <x-section>
        <div class="max-w-2xl mx-auto p-6 bg-white rounded-2xl shadow-md space-y-6">
            <header>
                <h2 class="text-2xl font-semibold text-gray-800">
                    Add New Suberloogo
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Fill in the form below to create a new scan record.
                </p>
            </header>

            <form action="{{ route('admin.scan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
        <input type="text" id="name" name="name" required value="{{ old('name') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
    </div>

    <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
        <input type="text" id="phone" name="phone" required value="{{ old('phone') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
    </div>

    <div>
        <label for="DateNotaayoScan" class="block text-sm font-medium text-gray-700">Date of Scan</label>
        <input type="date" id="DateNotaayoScan" name="DateNotaayoScan" required value="{{ old('DateNotaayoScan') }}"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
    </div>

    <div>
        <label for="Description" class="block text-sm font-medium text-gray-700">Description</label>
        <textarea id="Description" name="Description" rows="4"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
        >{{ old('Description') }}</textarea>
    </div>

    <div>
        <label for="FilePDForDocs" class="block text-sm font-medium text-gray-700">Upload PDF (optional)</label>
        <input type="file" id="FilePDForDocs" name="FilePDForDocs" accept=".pdf,.doc,.docx"
    class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">

    </div>

    <div class="pt-4">
        <button type="submit"
            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
            Create Scan
        </button>
    </div>
</form>

        </div>
    </x-section>
</x-app-layout>
